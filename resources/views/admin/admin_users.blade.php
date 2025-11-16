@include('admin.admin_header')

<div class="wrapper">

    @include('admin.admin_sidebar')

    <div class="main">

        @include('admin.admin_navbar')

        <main class="content">
            <div class="container ">

                <!-- Page Header with Create Button -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Users</h2>
                    <a href="{{ route('register') }}" class="btn btn-success">Create User</a>
                </div>

                <!-- Users Table -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <table id="usersTable" class="table table-striped table-bordered">
                            <thead class="table-primary">
                                <tr>
                                    <th>#</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ ucfirst($user->role) }}</td>
                                        <td>
                                            @if ($user->role === 'admin')
                                                <span class="badge bg-success">Active</span>
                                            @elseif($user->last_login_at)
                                                <span
                                                    class="badge bg-info text-dark">{{ $user->last_login_at->diffForHumans() }}</span>
                                            @else
                                                <span class="badge bg-secondary">Never logged in</span>
                                            @endif
                                        </td>

                                        <td class="d-flex gap-1">

                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                    Delete
                                                </button>
                                            </form>


                                        </td>
                                    </tr>
                                @endforeach
                                @if ($users->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center">No users found.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
   @include('admin.admin_footer')
    </div>
</div>

@include('admin.admin_script')
