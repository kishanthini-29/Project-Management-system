@include('admin.admin_header')

<div class="wrapper">
    @include('admin.admin_sidebar')

    <div class="main">
        @include('admin.admin_navbar')

        <div class="container mt-4">
            <!-- Page Header + Export PDF Button -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Tasks</h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('tasks.create') }}" class="btn btn-success btn-sm">+ Add Task</a>
                    <a href="{{ route('tasks.exportPdf') }}" class="btn btn-danger btn-sm">
                        <i class="bi bi-file-earmark-pdf"></i> Export PDF
                    </a>
                </div>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Tasks Grid -->
            <div class="row g-4">
                @forelse($tasks as $task)
                    <div class="col-md-6 col-lg-4">
                        <div class="card shadow-sm h-100 task-card border-0" style="border-radius:12px;">
                            <div class="card-body d-flex flex-column">
                                <!-- Task Header -->
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-1">{{ $task->title }}</h5>
                                    <span class="badge
                                        @switch($task->status)
                                            @case('pending') bg-warning text-dark @break
                                            @case('completed') bg-success @break
                                            @case('in-progress') bg-info text-dark @break
                                            @default bg-secondary
                                        @endswitch
                                    ">
                                        {{ ucfirst(str_replace('-', ' ', $task->status)) }}
                                    </span>
                                </div>

                                <!-- Task Details -->
                                <p class="mb-1"><strong>Board:</strong> {{ $task->board->name ?? '-' }}</p>
                                <p class="mb-1"><strong>Folder:</strong> {{ $task->folder->name ?? '-' }}</p>
                                <p class="mb-1"><strong>Due:</strong> {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '-' }}</p>
                                <p class="mb-2"><strong>Created By:</strong> {{ $task->creator->name ?? '-' }}</p>

                                <!-- Attachments -->
                                <div class="attachments mb-2">
                                    <h6 class="small text-muted mb-1">Attachments</h6>
                                    @if ($task->attachments && $task->attachments->count())
                                        <ul class="list-group list-group-flush mb-2">
                                            @foreach ($task->attachments as $attachment)
                                                <li class="list-group-item d-flex justify-content-between align-items-center p-1 border-0">
                                                    <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="small text-decoration-none">
                                                        {{ Str::limit(basename($attachment->file_path), 25) }}
                                                    </a>
                                                    <form action="{{ route('attachments.destroy', $attachment->id) }}" method="POST" class="m-0 p-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger p-0 px-1" onclick="return confirm('Delete this file?')">x</button>
                                                    </form>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="small text-muted">No attachments</p>
                                    @endif

                                    <!-- Upload Attachment -->
                                    <form action="{{ route('attachments.store', $task->id) }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 mt-1">
                                        @csrf
                                        <input type="file" name="file" class="form-control form-control-sm" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Upload</button>
                                    </form>
                                </div>

                                <hr class="my-2">

                                <!-- Actions -->
                                <div class="mt-auto d-flex gap-2">
                                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning flex-fill">Edit</a>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="flex-fill">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted text-center">No tasks found. Click "Add Task" to create one.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@include('admin.admin_footer')
@include('admin.admin_script')
