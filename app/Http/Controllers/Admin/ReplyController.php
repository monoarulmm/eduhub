<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reply;
use App\Models\Comment;

class ReplyController extends Controller
{
    // সব replies দেখাবে
    public function index()
    {
         $replies = Reply::with('comment')->latest()->get();
         $comments = Comment::latest()->get();
        return view('content.admin.comment&reply.index', compact('replies','comments'));
    }

   

    // নতুন reply save
    public function store(Request $request)
    {
        $request->validate([
            'comment_id' => 'required|exists:comments,id',
            'reply_text' => 'required|string',
        ]);

        $user = Auth::user(); // logged-in user

        Reply::create([
            'name'       => $user->name,
            'email'      => $user->email,
            'comment_id' => $request->comment_id,
            'reply_text' => $request->reply_text,
        ]);

        return redirect()->route('replies.index')->with('success', 'Reply created successfully!');
    }

    // edit reply form
    public function edit(Reply $reply)
    {
        $comments = Comment::all();
        return view('content.admin.replies.edit', compact('reply', 'comments'));
    }

    // update reply
    public function update(Request $request, Reply $reply)
    {
        $request->validate([
            'comment_id' => 'required|exists:comments,id',
            'reply_text' => 'required|string',
        ]);

        $user = Auth::user();

        $reply->update([
            'name'       => $user->name,
            'email'      => $user->email,
            'comment_id' => $request->comment_id,
            'reply_text' => $request->reply_text,
        ]);

        return redirect()->route('replies.index')->with('success', 'Reply updated successfully!');
    }

    // delete reply
    public function destroy(Reply $reply)
    {
        $reply->delete();
        return redirect()->route('replies.index')->with('success', 'Reply deleted successfully!');
    }
}
