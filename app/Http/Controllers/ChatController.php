<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())
            ->get();

        $conversations = auth()->user()
            ->conversations()
            ->with('users', 'messages.user')
            ->get();

        return view('chat.index', compact(
            'users',
            'conversations'
        ));
    }

    public function start(User $user)
    {
        $conversation = Conversation::between(
            auth()->id(),
            $user->id
        );

        if (!$conversation) {

            $conversation = Conversation::create();

            $conversation->users()->attach([
                auth()->id(),
                $user->id
            ]);
        }

        return redirect()->route(
            'chat.show',
            $conversation
        );
    }

    public function show(Conversation $conversation)
    {
        abort_unless(
            $conversation->users
                ->contains(auth()->id()),
            403
        );

        $messages = $conversation->messages()
            ->with('user')
            ->get();

        return view('chat.show', compact(
            'conversation',
            'messages'
        ));
    }

    public function send(
        Request $request,
        Conversation $conversation
    ) {

        $request->validate([
            'body' => ['required']
        ]);

        $message = $conversation->messages()
            ->create([
                'user_id' => auth()->id(),
                'body' => $request->body
            ]);

        $message->load('user');

        broadcast(
            new MessageSent($message)
        )->toOthers();

        return response()->json([
            'success' => true
        ]);
    }
}
