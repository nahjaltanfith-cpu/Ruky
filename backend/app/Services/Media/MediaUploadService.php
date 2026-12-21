<?php

declare(strict_types=1);

namespace App\Services\Media;

use App\Enums\AuditAction;
use App\Models\Media;
use App\Models\User;
use App\Services\Security\AuditLogger;
use App\Services\Security\HtmlSanitizer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Secure upload pipeline:
 *  1. the real type is read from the file's bytes (finfo / magic bytes),
 *     not from the client's extension or Content-Type;
 *  2. the stored extension comes from that detected type;
 *  3. images must decode as images (rejects polyglots with a fake header);
 *  4. the file gets a random UUID name inside a date folder;
 *  5. the upload disk never executes scripts (see public/media/.htaccess
 *     and the nginx rule in docs/DEPLOYMENT.md).
 */
final class MediaUploadService
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly HtmlSanitizer $sanitizer,
    ) {}

    /** @return LengthAwarePaginator<int, Media> */
    public function paginate(?string $mimeGroup, int $perPage): LengthAwarePaginator
    {
        return Media::query()
            ->with('uploader:id,name')
            ->when($mimeGroup, fn ($q, string $g) => $q->where('mime_type', 'like', addcslashes($g, '%_\\').'/%'))
            ->latest()
            ->paginate($perPage);
    }

    public function store(UploadedFile $file, User $uploader, ?string $altText): Media
    {
        $mime = $this->detectMime($file);
        $extension = $this->allowedTypes()[$mime] ?? null;

        if ($extension === null) {
            throw ValidationException::withMessages(['file' => 'This file type is not allowed.']);
        }

        if (str_starts_with($mime, 'image/') && (int) $file->getSize() > (int) config('cms.media.max_size_kb') * 1024) {
            $mb = round((int) config('cms.media.max_size_kb') / 1024, 1);
            throw ValidationException::withMessages(['file' => "The image may not be larger than {$mb} MB."]);
        }

        [$width, $height] = $this->imageDimensions($file, $mime);

        $disk = (string) config('cms.media.disk');
        $uuid = (string) Str::uuid();
        $directory = now()->format('Y/m');
        $path = Storage::disk($disk)->putFileAs($directory, $file, "{$uuid}.{$extension}");

        if ($path === false) {
            throw ValidationException::withMessages(['file' => 'The file could not be stored.']);
        }

        try {
            return DB::transaction(function () use ($file, $uploader, $altText, $mime, $extension, $width, $height, $disk, $uuid, $path): Media {
                $media = new Media(['alt_text' => $this->sanitizer->plain($altText)]);
                $media->forceFill([
                    'uuid' => $uuid,
                    'uploaded_by' => $uploader->id,
                    'disk' => $disk,
                    'path' => $path,
                    'original_name' => Str::limit($this->sanitizer->plain($file->getClientOriginalName()) ?? 'file', 250, ''),
                    'mime_type' => $mime,
                    'extension' => $extension,
                    'size' => (int) $file->getSize(),
                    'width' => $width,
                    'height' => $height,
                ])->save();

                $this->audit->log(AuditAction::Uploaded, $media, null, $media->only(['path', 'mime_type', 'size']));

                return $media;
            });
        } catch (Throwable $e) {
            Storage::disk($disk)->delete($path);

            throw $e;
        }
    }

    public function updateAltText(Media $media, ?string $altText): Media
    {
        $media->update(['alt_text' => $this->sanitizer->plain($altText)]);
        $this->audit->logChanges(AuditAction::Updated, $media);

        return $media;
    }

    /** Soft delete keeps the file so content that still links to it is not broken. */
    public function delete(Media $media): void
    {
        DB::transaction(function () use ($media): void {
            $media->delete();
            $this->audit->log(AuditAction::Deleted, $media);
        });
    }

    /** @return array<string, string> detected MIME type => stored extension */
    private function allowedTypes(): array
    {
        /** @var array<string, string> */
        return config('cms.media.allowed_types');
    }

    private function detectMime(UploadedFile $file): string
    {
        $path = $file->getRealPath();
        $mime = is_string($path) && is_readable($path)
            ? (new \finfo(FILEINFO_MIME_TYPE))->file($path)
            : false;

        return is_string($mime) ? strtolower($mime) : 'application/octet-stream';
    }

    /** @return array{0: int|null, 1: int|null} */
    private function imageDimensions(UploadedFile $file, string $mime): array
    {
        if (! str_starts_with($mime, 'image/') || $mime === 'image/svg+xml') {
            return [null, null];
        }

        $info = @getimagesize($file->getRealPath());

        if ($info === false || $info[0] < 1 || $info[1] < 1) {
            throw ValidationException::withMessages(['file' => 'The image could not be read.']);
        }

        $max = (int) config('cms.media.max_image_dimension');
        if ($info[0] > $max || $info[1] > $max) {
            throw ValidationException::withMessages(['file' => "The image may not be larger than {$max}px on either side."]);
        }

        return [$info[0], $info[1]];
    }
}
