@include('admin.admin_header')

<div class="wrapper">

    @include('admin.admin_sidebar')

    <div class="main">

        @include('admin.admin_navbar')

        <div class="container mt-5 card p-4 shadow-sm" style="max-width: 700px;">

            <h2 class="fw-bold mb-4">Edit Board</h2>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('boards.update', $board->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Board Name</label>
                    <input type="text" name="name" value="{{ old('name', $board->name) }}" class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Workspace</label>
                    <select name="workspace_id" class="form-select" required>
                        <option value="">Select Workspace</option>
                        @foreach ($workspaces as $workspace)
                            <option value="{{ $workspace->id }}"
                                {{ $board->workspace_id == $workspace->id ? 'selected' : '' }}>
                                {{ $workspace->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">View Type</label>
                    <select name="view_type" class="form-select" required>
                        <option value="kanban" {{ $board->view_type == 'kanban' ? 'selected' : '' }}>Kanban</option>
                        <option value="table" {{ $board->view_type == 'table' ? 'selected' : '' }}>Table</option>
                        <option value="calendar" {{ $board->view_type == 'calendar' ? 'selected' : '' }}>Calendar
                        </option>
                    </select>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('boards.index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary px-4">Update Board</button>
                </div>

            </form>
        </div>
    </div>

</div>
    @include('admin.admin_footer')
@include('admin.admin_script')
