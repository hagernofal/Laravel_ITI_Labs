<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use App\Models\Task;

use App\Models\User;

use App\Models\TaskImage;

use App\Http\Requests\StoreTaskRequest;

use App\Http\Requests\UpdateTaskRequest;

use Illuminate\Support\Facades\Storage;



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

        $tasks = Task::with(['user', 'assignee', 'comments.user', 'images'])->paginate(5);

        return view("tasks.index", ["tasks" => $tasks]);
    }



    public function show($id)

    {

        $task = Task::findOrFail($id);

        return view("tasks.show", ["task" => $task]);
    }



    public function create()

    {

        $users = User::all();

        return view("tasks.create", compact("users"));
    }



    public function store(StoreTaskRequest $request)

    {

        $validated = $request->validated();

        $validated['user_id'] = $validated['creator_id'];

        unset($validated['creator_id']);



        $task = Task::create($validated);



        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $file) {

                $path = $file->store('tasks', 'public');

                $task->images()->create(['path' => $path]);
            }
        }

        return redirect()->route("tasks.index");
    }



    public function edit($id)

    {

        $task = Task::findOrFail($id);

        $users = User::all();

        return view("tasks.edit", ["task" => $task, "users" => $users]);
    }





    public function update(UpdateTaskRequest $request, $id)

    {

        $task = Task::findOrFail($id);

        $validated = $request->validated();

        $validated['user_id'] = $validated['creator_id'];

        unset($validated['creator_id']);

        if ($request->hasFile('images')) {

            foreach ($task->images as $image) {

                Storage::disk('public')->delete($image->path);

                $image->delete();
            }



            foreach ($request->file('images') as $file) {

                $path = $file->store('tasks', 'public');

                $task->images()->create(['path' => $path]);
            }
        }

        $task->update($validated);

        return redirect()->route("tasks.index");
    }



    public function destroy($id)

    {

        $task = Task::findOrFail($id);

        foreach ($task->images as $image) {

            Storage::disk('public')->delete($image->path);
        }

        $task->delete();

        return redirect()->route("tasks.index");
    }
}
