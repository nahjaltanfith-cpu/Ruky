<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ContactMessageRequest;
use App\Services\ContactMessageService;
use Illuminate\Http\JsonResponse;

final class ContactMessageController extends Controller
{
    public function __invoke(ContactMessageRequest $request, ContactMessageService $messages): JsonResponse
    {
        $messages->submit($request->toData());

        return response()->json(['message' => 'Your message has been received.'], 201);
    }
}
