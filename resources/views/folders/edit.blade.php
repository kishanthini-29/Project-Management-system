@extends('admin.admin_header')

@section('content')
    <div class="wrapper">
        @include('admin.admin_sidebar')

        <div class="main">
            @include('admin.admin_navbar')

            <div class="container mt-5 card p-3">
                <h2 class="fw-bold mb-4">Edit Folder</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('folders.update', $folder->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Folder Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name', $folder->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="board_id" class="form-label">Board</label>
                        <select name="board_id" id="board_id" class="form-select" required>
                            <option value="">Select Board</option>
                            @foreach ($boards as $board)
                                <option value="{{ $board->id }}" @if (old('board_id', $folder->board_id) == $board->id) selected @endif>
                                    {{ $board->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="parent_id" class="form-label">Parent Folder</label>
                        <select name="parent_id" id="parent_id" class="form-select">
                            <option value="">None</option>
                            @foreach ($folders as $parentFolder)
                                @if ($parentFolder->id != $folder->id)
                                    <option value="{{ $parentFolder->id }}"
                                        @if (old('parent_id', $folder->parent_id) == $parentFolder->id) selected @endif>
                                        {{ $parentFolder->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Folder</button>
                        <a href="{{ route('folders.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
  @include('admin.admin_footer')
    @include('admin.admin_script')
