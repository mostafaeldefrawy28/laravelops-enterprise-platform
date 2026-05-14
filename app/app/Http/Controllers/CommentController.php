<?php

namespace App\Http\Controllers;

use App\Comment;
use Illuminate\Http\Request;

/**
 * Controller responsible for storing blog comments.
 *
 * Visitors can submit their name and comment text on a blog post.  The
 * store method validates the incoming request, persists the comment to
 * the database and redirects back to the blog detail page with a
 * success message.
 */
class CommentController extends Controller
{
    /**
     * Persist a new comment for a given blog post.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id  Blog identifier
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, $id)
    {
        // Validate required fields
        $request->validate([
            'name'    => 'required|string|max:255',
            'comment' => 'required|string',
        ]);

        // Create the comment
        Comment::create([
            'blog_id' => $id,
            'name'    => $request->input('name'),
            'comment' => $request->input('comment'),
        ]);

        // Redirect back with a success message
        return back()->with('message', 'تم إضافة التعليق بنجاح.');
    }
}