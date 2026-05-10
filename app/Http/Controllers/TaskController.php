<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
class TaskController extends Controller
{
    private  $tasks = [
        [
            "id" => 1,
            "title" => "Buy groceries",
            "description" => "Purchase weekly groceries: milk, eggs, bread, fruits",
            "due_date" => "2026-05-05",
            "creator" => "Mona Ali",
        ],
        [
            "id" => 2,
            "title" => "Finish report",
            "description" => "Complete the quarterly financial report for the team meeting",
            "due_date" => "2026-05-10",
            "creator" => "Mona Ali",
        ],
        [
            "id" => 3,
            "title" => "Plan vacation",
            "description" => "Research and plan the summer vacation itinerary",
            "due_date" => "2026-06-01",
            "creator" => "Mona Ali",
        ],
    ];

    public function index()
    {
        $tasks=Task::paginate(10);
        return view("tasks.index", ["tasks" => $tasks]);
    }

    public function show($id)
    {
        $task=Task::findOrFail($id);
        return view("tasks.show", ["task" => $task]);
    }


    public function create()
    {
        $users=User::all();
        return view("tasks.create",compact("users"));
    }

    public function store(Request $request)
    {
        Task::create([
            "title" => $request->title,
            "description" => $request->description,
            "due_date" => $request->due_date,
            "user_id" => $request->user_id,
        ]);
        return redirect()->route("tasks.index");
    }

    public function edit($id)
    {
        $task=Task::findOrFail($id);
        $users=User::all();
        return view("tasks.edit", ["task" => $task, "users" => $users]);
    }


    public function update(Request $request, $id)
    {
        $task=Task::findOrFail($id);
        $task->update([
            "title" => $request->title,
            "description" => $request->description,
            "due_date" => $request->due_date,
            "user_id" => $request->user_id,
        ]);
        return redirect()->route("tasks.index");
    }

    public function destroy($id)
    {
        $task=Task::findOrFail($id);
        $task->delete();
        return redirect()->route("tasks.index");
    }
}
