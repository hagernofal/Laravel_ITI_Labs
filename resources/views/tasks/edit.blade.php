@extends("layouts.app")
@section("page title", "Edit Task")
@section("content")
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Task {{ $task['title'] }}</h1>
    </div>
    <div class="row">
        <form method="post" action="{{ route('tasks.update', ['task' => $task['id']]) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter task title" value="{{ $task->title }}" required />
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" name="description" id="description" rows="5" placeholder="Enter task description" required>{{ $task->description }}</textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" class="form-control" id="due_date" name="due_date" value="{{ $task->due_date }}" required />
                </div>
                <div class="col-md-6">
                    <label for="user_id" class="form-label">Creator</label>
                    <select class="form-select" id="user_id" name="user_id" required>
                        <option value="" selected disabled>Select creator</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $task->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-4">Update Task</button>
        </form>
    </div>
@endsection
