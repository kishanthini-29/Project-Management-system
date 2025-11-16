@include('admin.admin_header')

<div class="wrapper">
    @include('admin.admin_sidebar')

    <div class="main">
        @include('admin.admin_navbar')

        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-primary text-white text-center">
                            <h4 class="mb-0">{{ isset($board) ? 'Edit Board' : 'Create Board' }}</h4>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form
                                action="{{ isset($board) ? route('boards.update', $board->id) : route('boards.store') }}"
                                method="POST">
                                @csrf
                                @if (isset($board))
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Board Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $board->name ?? '') }}" placeholder="Enter board name"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Workspace</label>
                                    <select name="workspace_id" class="form-control" required>
                                        <option value="">Select Workspace</option>
                                        @foreach ($workspaces as $workspace)
                                            <option value="{{ $workspace->id }}"
                                                {{ old('workspace_id', $board->workspace_id ?? '') == $workspace->id ? 'selected' : '' }}>
                                                {{ $workspace->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">View Type</label>
                                    <select name="view_type" class="form-control" required>
                                        <option value="">Select View Type</option>
                                        @foreach ($viewTypes as $type)
                                            <option value="{{ $type }}"
                                                {{ old('view_type', $board->view_type ?? '') == $type ? 'selected' : '' }}>
                                                {{ ucfirst($type) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success">
                                        {{ isset($board) ? 'Update' : 'Create' }}
                                    </button>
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
