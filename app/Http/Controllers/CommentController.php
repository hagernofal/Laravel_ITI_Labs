<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Task;
use App\Http\Requests\StoreCommentRequest;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, $task_id)
    {
        $task = Task::findOrFail($task_id);
        $task->comments()->create([
            "message" => $request->message,
            "user_id" => Auth::id(),
        ]);

        return redirect()->route("tasks.show", ["task" => $task_id])
            ->with('success', 'تم إضافة التعليق بنجاح');
    }
}
