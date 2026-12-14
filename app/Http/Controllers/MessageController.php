<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    // Public: a visitor sends a message.
    public function store(ContactMessageRequest $request): JsonResponse
    {
        Message::create($request->validated());

        return response()->json(['status' => 'sent'], 201);
    }

    // Owner only: the private inbox.
    public function inbox(): Response
    {
        return Inertia::render('Messages/Inbox', [
            'messages' => Message::latest('id')
                ->get(['id', 'name', 'email', 'subject', 'body', 'read_at', 'created_at']),
        ]);
    }

    // Owner only: mark one message as read.
    public function markRead(Message $message): JsonResponse
    {
        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        return response()->json($message);
    }
}
