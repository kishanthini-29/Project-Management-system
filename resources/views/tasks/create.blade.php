@include('admin.admin_header')

<div class="wrapper">
    @include('admin.admin_sidebar')

    <div class="main">
        @include('admin.admin_navbar')

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">{{ isset($task) ? 'Edit Task' : 'Create Task' }}</h4>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}"
                                method="POST">
                                @csrf
                                @if (isset($task))
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Title</label>
                                    <input type="text" name="title" class="form-control"
                                        value="{{ old('title', $task->title ?? '') }}" placeholder="Enter task title"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea name="description" class="form-control" rows="4" placeholder="Enter task description">{{ old('description', $task->description ?? '') }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Board</label>
                                        <select name="board_id" class="form-control" required>
                                            <option value="">Select Board</option>
                                            @foreach ($boards as $board)
                                                <option value="{{ $board->id }}"
                                                    {{ old('board_id', $task->board_id ?? '') == $board->id ? 'selected' : '' }}>
                                                    {{ $board->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Folder</label>
                                        <select name="folder_id" class="form-control" required>
                                            <option value="">Select Folder</option>
                                            @foreach ($folders as $folder)
                                                <option value="{{ $folder->id }}"
                                                    {{ old('folder_id', $task->folder_id ?? '') == $folder->id ? 'selected' : '' }}>
                                                    {{ $folder->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Status</label>
                                        <select name="status" class="form-control" required>
                                            @foreach ($statuses as $status)
                                                <option value="{{ $status }}"
                                                    {{ old('status', $task->status ?? '') == $status ? 'selected' : '' }}>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Due Date</label>
                                        <input type="date" name="due_date" class="form-control"
                                            value="{{ old('due_date', $task->due_date ?? '') }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Created By</label>
                                    <select name="created_by" class="form-control" required>
                                        <option value="">Select User</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ old('created_by', $task->created_by ?? '') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit"
                                        class="btn btn-success">{{ isset($task) ? 'Update' : 'Create' }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@include('admin.admin_footer')
@include('admin.admin_script')
