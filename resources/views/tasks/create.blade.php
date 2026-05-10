@extends("layouts.app")
@section("page title", "Create Task")
@section("content")
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Create Task</h1>
    </div>
    <div class="row">
        <form method="post" action="{{ route('tasks.store') }}">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter task title" required />
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" name="description" id="description" rows="5" placeholder="Enter task description" required></textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="due_date" class="form-label">Due Date</label>
                    <input type="date" class="form-control" id="due_date" name="due_date" required />
                </div>
                <div class="col-md-6">
                    <label for="user_id" class="form-label">Creator</label>
                    <select class="form-select" id="user_id" name="user_id" required>
                        <option value="" selected disabled>Select creator</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-4">Create Task</button>
        </form>
    </div>
@endsection
