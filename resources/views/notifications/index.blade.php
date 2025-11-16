@include('admin.admin_header')

<div class="wrapper">

    @include('admin.admin_sidebar')

    <div class="main">

        @include('admin.admin_navbar')

        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">
                    <i class="bi bi-bell-fill text-warning"></i> Notifications
                </h2>

                <span class="badge bg-danger fs-6 px-3 py-2 shadow-sm">
                    {{ $notifications->whereNull('read_at')->count() }} Unread
                </span>
            </div>

            @if (session('success'))
                <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
            @endif

            @if ($notifications->count() > 0)
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">

                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th style="width: 70px;">ID</th>
                                    <th>Message</th>
                                    <th style="width: 180px;">Status</th>
                                    <th style="width: 160px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($notifications as $notification)
                                    <tr class="{{ $notification->read_at ? '' : 'table-warning' }}">
                                        <td class="fw-bold">{{ $notification->id }}</td>

                                        <td>
                                            <div class="d-flex align-items-start">
                                                <i class="bi bi-chat-square-text text-primary fs-5 me-2"></i>
                                                <span>{{ $notification->message }}</span>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($notification->read_at)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle"></i> Read
                                                </span>
                                                <br>
                                                <small
                                                    class="text-muted">{{ $notification->read_at->format('d M Y, H:i') }}</small>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-exclamation-circle"></i> Unread
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if (!$notification->read_at)
                                                <form action="{{ route('notifications.markRead', $notification->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-success shadow-sm">
                                                        <i class="bi bi-check2-square"></i> Mark Read
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small fst-italic">No action needed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            @else
                <div class="text-center p-5">
                    <i class="bi bi-bell-slash fs-1 text-muted"></i>
                    <p class="text-muted mt-2">No notifications found.</p>
                </div>
            @endif

        </div>

    </div>

</div>
 @include('admin.admin_footer')
@include('admin.admin_script')
