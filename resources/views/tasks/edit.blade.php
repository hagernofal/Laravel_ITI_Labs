<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Task: <span class="text-primary">{{ $task->title }}</span></h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="{{ route('tasks.update', ['task' => $task->id]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif -->

                <!-- Row 1: Title -->
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Title</label>
                    <input type="text" class="form-control" name="title" id="title" value="{{ $task->title }}" required />
                </div>
                @error('title')
                <div class="text-danger mb-3">{{ $message }}</div>
                @enderror

                <!-- Row 2: Description -->
                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Description</label>
                    <textarea class="form-control" name="description" id="description" rows="4" required>{{ $task->description }}</textarea>
                </div>
                @error('description')
                <div class="text-danger mb-3">{{ $message }}</div>
                @enderror


                <!-- Row 3: Due Date & Creator -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="due_date" class="form-label fw-bold">Due Date</label>
                        <input type="date" class="form-control" id="due_date" name="due_date" value="{{ $task->due_date->format('Y-m-d') }}" required />
                    </div>
                    @error('due_date')
                    <div class="text-danger mb-3">{{ $message }}</div>
                    @enderror

                    <div class="col-md-6">
                        <label for="creator_id" class="form-label fw-bold">Creator</label>
                        <select class="form-select" id="creator_id" name="creator_id" required>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $task->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('creator_id')
                    <div class="text-danger mb-3">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Row 4: Priority & Status -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ $task->priority == 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                    </div>
                    @error('priority')
                    <div class="text-danger mb-3">{{ $message }}</div>
                    @enderror
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="to-do" {{ $task->status == 'to-do' ? 'selected' : '' }}>To Do</option>
                            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                    </div>
                    @error('status')
                    <div class="text-danger mb-3">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Row 5: Assignee -->
                <div class="mb-4">
                    <label for="assignee_id" class="form-label fw-bold">Assignee</label>
                    <select class="form-select" id="assignee_id" name="assignee_id" required>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $task->assignee_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                @error('assignee_id')
                <div class="text-danger mb-3">{{ $message }}</div>
                @enderror
                @if($task->images->count() > 0)
                <div class="mb-3">
                    <label class="form-label fw-bold d-block">Current Images</label>
                    <div class="d-flex flex-wrap gap-2 p-2 border rounded bg-light">
                        @foreach($task->images as $image)
                        <div class="text-center">
                            <img src="{{ $image->image_url }}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        @endforeach
                    </div>
                    <small class="text-muted">Uploading new images will replace the existing ones.</small>
                </div>
                @endif

                <div class="mb-4">
                    <label for="images" class="form-label fw-bold">Upload New Images (JPG, PNG only)</label>
                    <input type="file" name="images[]" id="images" class="form-control @error('images*') is-invalid @enderror" multiple />
                    @error('images')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                    <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Update Task</button>
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

        </div>
    </div>
</x-app-layout>
