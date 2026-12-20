<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\ContactMessageResource;
use App\Models\ContactMessage;
use App\Services\ContactMessageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class ContactMessageController extends Controller
{
    public function __construct(
        private readonly ContactMessageService $messages,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', ContactMessage::class);
        $validated = $request->validate([
            'unread' => ['sometimes', 'boolean'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return ContactMessageResource::collection($this->messages->paginate(
            (bool) ($validated['unread'] ?? false),
            (int) ($validated['per_page'] ?? config('cms.pagination.admin_per_page')),
        ));
    }

    public function show(ContactMessage $message): ContactMessageResource
    {
        Gate::authorize('view', $message);

        return ContactMessageResource::make($this->messages->markAsRead($message));
    }

    public function destroy(ContactMessage $message): Response
    {
        Gate::authorize('delete', $message);
        $this->messages->delete($message);

        return response()->noContent();
    }
}
