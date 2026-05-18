<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Product;
use App\Models\Reply;

class CommentController extends Controller
{
    /**
     * Admin: Show all comments
     */
    public function index()
    {
        // Load comments with related product and replies
        $comments = Comment::with(['product', 'replies'])->paginate(10);
        $replies = Reply::all();

        return view('content.admin.comment&reply.index', compact('comments', 'replies'));
    }

    /**
     * Front-end: Store comment
     * Route model binding ensures $product exists
     */
    public function store(Request $request, Product $product)
    {
        // Validate input (no need for product_id)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'comment_text' => 'required|string',
        ]);

        // Create comment using the product ID from route binding
        Comment::create([
            'product_id' => $product->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'comment_text' => $request->comment_text,
        ]);

        return redirect()->back()->with('success', 'Comment added successfully!');
    }

    /**
     * Admin: Update comment
     */
    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment_text' => 'required|string',
        ]);

        $comment->update([
            'name' => $request->name,
            'email' => $request->email,
            'comment_text' => $request->comment_text,
        ]);

        return redirect()->route('comments.index')->with('success', 'Comment updated successfully!');
    }

    /**
     * Admin: Delete comment
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->route('comments.index')->with('success', 'Comment deleted successfully!');
    }
}
