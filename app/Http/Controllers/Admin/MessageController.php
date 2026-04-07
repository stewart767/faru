<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageController extends Controller
{
    public function index()
    {
        return view('admin.messages.index', ['messages' => Message::latest()->paginate(15)]);
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return back()->with('success', 'Message deleted successfully.');
    }
}
