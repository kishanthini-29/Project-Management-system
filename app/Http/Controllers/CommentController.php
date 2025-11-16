<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{

    public function store(Request $request, Task $task)
    {

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);


        Comment::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),

        ]);

        return redirect()->back()->with('success', 'Comment added successfully!');
    }


    public function destroy(Comment $comment)
    {

        if (Auth::id() !== $comment->user_id) {
            return redirect()->back()->with('error', 'You are not authorized to delete this comment.');
        }

        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted successfully!');
    }
}
