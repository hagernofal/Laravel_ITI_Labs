<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Task List</h1>
            </div>
            <div class="row mb-3">
                <div class="col-auto">
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create New Task</a>
                </div>
            </div>
            <div class="row">
                <table class="table table-striped table-hover table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">slug</th>
                            <th scope="col">Description</th>
                            <th scope="col">Due Date</th>
                            <th scope="col">Status</th>
                            <th scope="col">Priority</th>
                            <th scope="col">Creator</th>
                            <th scope="col">Assigned To</th>
                            <th scope="col">Images Num</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                        <tr>
                            <td>{{ $task->id }}</td>
                            <td>{{ $task->title }}</td>
                            <td style="color: red;">{{ $task->slug }}</td>
                            <td>{{ $task->description }}</td>
                            <td>{{ $task->due_date }}</td>
                            <td>{{ $task->status }}</td>
                            <td>{{ $task->priority }}</td>
                            <td>{{ $task->assignee ? $task->assignee->name : 'Unassigned' }}</td>
                            <td>{{ $task->user->name }}</td>
                            <td>{{ $task->images->count() }}</td>
                            <td>{{ $task->created_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="btn btn-outline-success btn-sm">View</a>
                                <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn btn-outline-warning btn-sm ms-1">Edit</a>
                                <form method="post" action="{{ route('tasks.destroy', ['task' => $task['id']]) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm ms-1">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    {{ $tasks->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
