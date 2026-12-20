<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class MediaUploadTest extends AdminTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('media');
    }

    public function test_real_image_is_stored_under_a_random_name(): void
    {
        $this->actingAsRole(Role::Author);

        $response = $this->postJson('/api/v1/admin/media', [
            'file' => UploadedFile::fake()->image('../../evil name.png', 40, 30),
        ])->assertCreated();

        $media = Media::query()->sole();
        $this->assertMatchesRegularExpression('#^\d{4}/\d{2}/[0-9a-f-]{36}\.png$#', $media->path);
        $this->assertSame(40, $media->width);
        Storage::disk('media')->assertExists($media->path);
        $response->assertJsonMissingPath('data.path')->assertJsonMissingPath('data.disk');
    }

    public function test_php_file_disguised_as_image_is_rejected(): void
    {
        $this->actingAsRole(Role::Author);
        // A real file on disk, so the type is detected from its bytes.
        $path = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($path, '<?php echo "not an image"; ?>');
        $fake = new UploadedFile($path, 'photo.jpg', 'image/jpeg', null, true);

        $this->postJson('/api/v1/admin/media', ['file' => $fake])->assertUnprocessable();
        $this->assertSame(0, Media::query()->count());
    }

    public function test_author_cannot_delete_someone_elses_media(): void
    {
        $this->actingAsRole(Role::Editor);
        $this->postJson('/api/v1/admin/media', ['file' => UploadedFile::fake()->image('a.png')])->assertCreated();
        $media = Media::query()->sole();

        $this->actingAsRole(Role::Author);
        $this->deleteJson("/api/v1/admin/media/{$media->id}")->assertForbidden();
    }
}
