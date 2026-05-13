<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow">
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
                            <li class="list-group-item"><strong>Assigned To:</strong> {{ $task->assignee->name }}</li>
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

                <h2 class="mt-4">Comments</h2>

                @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('comments.store', ['task' => $task->id]) }}" method="post" class="mb-4">
                    @csrf

                    <input type="hidden" name="user_id" value="1">

                    <div class="mb-3">
                        <textarea
                            name="message"
                            class="form-control @error('message') is-invalid @enderror"
                            placeholder="اكتب تعليقك هنا...">{{ old('message') }}</textarea>

                        @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Add Comment</button>
                </form>

                <hr>

                @forelse($task->comments as $comment)
                <div class="card mb-2">
                    <div class="card-body">
                        <p class="mb-1">{{ $comment->message }}</p>
                        <small class="text-muted">By: {{ $comment->user->name }} | {{ $comment->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @empty
                <p>No comments yet.</p>
                @endforelse
                <h2 class="mt-4">Images</h2>
                <div class="d-flex flex-wrap">
                    @forelse($task->images as $image)
                    <img src="{{ $image->image_url }}"
                        alt="Task Image"
                        class="m-2"
                        style="width: 150px; height: 150px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                </div>
                @empty
                <p>No images available for this task.</p>
                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>
