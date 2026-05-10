@extends("layouts.app")
@section("page title", "Task Details")
@section("content")
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Task Details</h1>
    </div>
    <div class="row">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $task->title }}</h5>
                <p class="card-text">{{ $task->description }}</p>
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Creator:</strong> {{ $task->user->name }}</li>
                    <li class="list-group-item"><strong>Due Date:</strong> {{ $task->due_date }}</li>
                    <li class="list-group-item"><strong>Created At:</strong> {{ $task->created_at->format('F d, Y h:i A') }}</li>
                    <li class="list-group-item"><strong>Updated At:</strong> {{ $task->updated_at->format('F d, Y h:i A') }}</li>
                </ul>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-success btn-sm">Back</a>
                <a href="{{ route('tasks.edit', ['task' => $task->id]) }}" class="btn btn-outline-warning btn-sm ms-1">Edit</a>
                <form method="post" action="{{ route('tasks.destroy', ['task' => $task->id]) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm ms-1">Delete</button>
                </form>
            </div>
        </div>
    </div>
@endsection
