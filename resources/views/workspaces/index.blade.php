@include('admin.admin_header')

<div class="wrapper">
    @include('admin.admin_sidebar')

    <div class="main">
        @include('admin.admin_navbar')

        <div class="container mt-5 card p-3">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Workspaces</h2>
                <a href="{{ route('workspaces.create') }}" class="btn btn-success btn-sm">+ Add Workspace</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table id="workspacesTable" class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Owner</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($workspaces as $workspace)
                            <tr>
                                <td>{{ $workspace->id }}</td>
                                <td>{{ $workspace->name }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ $workspace->owner->name }}</span>
                                </td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('workspaces.edit', $workspace->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('workspaces.destroy', $workspace->id) }}" method="POST"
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
