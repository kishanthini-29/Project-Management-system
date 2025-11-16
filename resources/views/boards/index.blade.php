@include('admin.admin_header')

<div class="wrapper">
    @include('admin.admin_sidebar')

    <div class="main">
        @include('admin.admin_navbar')

        <div class="container mt-5 card p-3">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold">Boards</h1>
                <a href="{{ route('boards.create') }}" class="btn btn-success btn-sm">+ Add Board</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table id="boardsTable" class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Workspace</th>
                            <th>View Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($boards as $board)
                            <tr>
                                <td>{{ $board->id }}</td>
                                <td>{{ $board->name }}</td>
                                <td>{{ $board->workspace->name ?? '-' }}</td>
                                <td>
                                    <span
                                        class="badge
                                        @if ($board->view_type == 'kanban') bg-info
                                        @elseif($board->view_type == 'table') bg-secondary
                                        @elseif($board->view_type == 'calendar') bg-primary
                                        @else bg-dark @endif
                                    ">
                                        {{ ucfirst($board->view_type) }}
                                    </span>
                                </td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('boards.edit', $board->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('boards.destroy', $board->id) }}" method="POST"
                                        class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
      @include('admin.admin_footer')
@include('admin.admin_script')




