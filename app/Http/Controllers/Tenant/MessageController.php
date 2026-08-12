<?php

namespace App\Http\Controllers\Tenant;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::where('sender_id', auth()->id())
            ->orWhere('receiver_id', auth()->id())
            ->latest()
            ->get();

        return view('tenant.messages.index', compact('messages'));
    }

    public function create()
    {
        return view('tenant.messages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'receiver_id' => 'nullable|exists:users,id',
        ]);

        if ($validated['receiver_id']) {
            $receiver = User::findOrFail($validated['receiver_id']);
        }

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $validated['receiver_id'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return redirect()->route('tenant.messages.index')->with('success', 'Message sent successfully.');
    }

    public function show(Message $message)
    {
        if ($message->sender_id !== auth()->id() && $message->receiver_id !== auth()->id()) {
            abort(403);
        }

        if ($message->receiver_id === auth()->id() && !$message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('tenant.messages.show', compact('message'));
    }
}
