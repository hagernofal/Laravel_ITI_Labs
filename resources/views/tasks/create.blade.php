<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Create Task</h1>
</div>
<div class="row">
    <form method="post" action="{{ route('tasks.store') }}" enctype="multipart/form-data">
        @csrf
        <!-- @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif -->
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" value="{{ old('title') }}" placeholder="Enter task title" required />
            @error('title')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description" rows="5" placeholder="Enter task description" required>{{ old('description') }}</textarea>
            @error('description')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="due_date" class="form-label">Due Date</label>
                <input type="date" class="form-control @error('due_date') is-invalid @enderror " id="due_date" value="{{ old('due_date') }}" name="due_date" required />
                @error('due_date')
                <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="creator_id" class="form-label">Creator</label>
                <select class="form-select @error('creator_id') is-invalid @enderror" id="creator_id" name="creator_id" required>
                    <option value="" selected disabled>Select creator</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('creator_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            @error('creator_id')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
            <select name="priority" class="form-control @error('priority') is-invalid @enderror">
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </div>
        @error('priority')
        <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control @error('status') is-invalid @enderror">
                <option value="to-do" {{ old('status') == 'to-do' ? 'selected' : '' }}>To Do</option>
                <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="done" {{ old('status') == 'done' ? 'selected' : '' }}>Done</option>
            </select>
        </div>
        @error('status')
        <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
        <div class="mb-3">
            <label for="assignee_id" class="form-label">Assignee</label>
            <select class="form-select @error('assignee_id') is-invalid @enderror" id="assignee_id" name="assignee_id" required>
                <option value="" selected disabled>Select assignee</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('assignee_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        @error('assignee_id')
        <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
        <div class="mb-3">
            <label for="images" class="form-label">Task Images (JPG, PNG only)</label>
            <input type="file" name="images[]" id="images" class="form-control @error('images*') is-invalid @enderror" multiple />

            @error('images')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror

            @error('images.*')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary mt-4">Create Task</button>
    </form>
</div>

        </div>
    </div>
</x-app-layout>
