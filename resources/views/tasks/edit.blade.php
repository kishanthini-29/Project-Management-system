@include('admin.admin_header')

@section('content')
    <div class="wrapper">
        @include('admin.admin_sidebar')

        <div class="main">
            @include('admin.admin_navbar')
            <br>
            <div class="container mt-4 card p-5">
                <h2 class="fw-bold mb-4">Edit Task</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title"
                            value="{{ old('title', $task->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" class="form-control" id="due_date" name="due_date"
                            value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @if (old('status', $task->status) == $status) selected @endif>
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="board_id" class="form-label">Board</label>
                        <select name="board_id" id="board_id" class="form-select" required>
                            <option value="">Select Board</option>
                            @foreach ($boards as $board)
                                <option value="{{ $board->id }}" @if (old('board_id', $task->board_id) == $board->id) selected @endif>
                                    {{ $board->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="folder_id" class="form-label">Folder</label>
                        <select name="folder_id" id="folder_id" class="form-select" required>
                            <option value="">Select Folder</option>
                            @foreach ($folders as $folder)
                                <option value="{{ $folder->id }}" @if (old('folder_id', $task->folder_id) == $folder->id) selected @endif>
                                    {{ $folder->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="created_by" class="form-label">Created By</label>
                        <select name="created_by" id="created_by" class="form-select" required>
                            <option value="">Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @if (old('created_by', $task->created_by) == $user->id) selected @endif>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Task</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
@include('admin.admin_footer')
    @include('admin.admin_script')
