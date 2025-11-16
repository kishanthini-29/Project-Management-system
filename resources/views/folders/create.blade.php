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
                            <h4 class="mb-0">{{ isset($folder) ? 'Edit Folder' : 'Create Folder' }}</h4>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form
                                action="{{ isset($folder) ? route('folders.update', $folder->id) : route('folders.store') }}"
                                method="POST">
                                @csrf
                                @if (isset($folder))
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Folder Name</label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Enter folder name" value="{{ old('name', $folder->name ?? '') }}"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Board</label>
                                    <select name="board_id" class="form-control" required>
                                        <option value="">Select Board</option>
                                        @foreach ($boards as $board)
                                            <option value="{{ $board->id }}"
                                                {{ old('board_id', $folder->board_id ?? '') == $board->id ? 'selected' : '' }}>
                                                {{ $board->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Parent Folder (Optional)</label>
                                    <select name="parent_id" class="form-control">
                                        <option value="">No Parent</option>
                                        @foreach ($folders as $f)
                                            <option value="{{ $f->id }}"
                                                {{ old('parent_id', $folder->parent_id ?? '') == $f->id ? 'selected' : '' }}>
                                                {{ $f->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success">
                                        {{ isset($folder) ? 'Update' : 'Create' }}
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
