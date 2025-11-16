@include('admin.admin_script')

<nav class="navbar navbar-expand navbar-light navbar-bg">
    <a class="sidebar-toggle js-sidebar-toggle">
        <i class="hamburger align-self-center"></i>
    </a>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">

            <!-- Notifications get the data through models  -->
            @php
                $unreadCount = \App\Models\Notification::where('user_id', auth()->id())
                    ->whereNull('read_at')
                    ->count();
            @endphp
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <div class="position-relative">
                        <i class="align-middle" data-feather="bell"></i>
                        @if ($unreadCount > 0)
                            <span class="badge bg-danger badge-number fs-5">{{ $unreadCount }}</span>
                        @endif
                    </div>
                </a>

                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0">
                    <div class="dropdown-menu-header">
                        {{ $unreadCount }} New Notification{{ $unreadCount != 1 ? 's' : '' }}
                    </div>

                    <div class="list-group">
                        @foreach (\App\Models\Notification::where('user_id', auth()->id())->orderBy('created_at', 'DESC')->take(5)->get() as $notify)
                            <form action="{{ route('notifications.markRead', $notify->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                    class="list-group-item list-group-item-action d-flex align-items-start border-0 @if (is_null($notify->read_at)) bg-light fw-bold @else bg-white @endif">
                                    <div class="flex-grow-1">
                                        <div class="mb-1">{{ $notify->message }}</div>
                                        <small class="text-muted">{{ $notify->created_at->diffForHumans() }}</small>
                                    </div>
                                    @if (is_null($notify->read_at))
                                        <span class="badge bg-primary rounded-pill ms-2">New</span>
                                    @endif
                                </button>
                            </form>
                        @endforeach
                    </div>

                    <div class="dropdown-menu-footer text-center py-2">
                        <a href="{{ route('notifications.index') }}"
                            class="text-decoration-none text-primary fw-semibold">View all notifications</a>
                    </div>

                </div>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="img/user.jpg" class="avatar img-fluid rounded me-1" alt="User Avatar" />
                    <span class="text-dark">{{ auth()->user()->name ?? 'User' }}</span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.admin_profile') }}">
                            <i class="align-middle me-1" data-feather="user"></i> Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('notifications.index') }}">
                            <i class="align-middle me-1" data-feather="bell"></i> Notifications
                            <span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="align-middle me-1" data-feather="log-out"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>

        </ul>
    </div>
</nav>


<!-- Bootstrap Bundle JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Feather Icons -->
<script src="https://unpkg.com/feather-icons"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize Feather icons
        if (window.feather) feather.replace();

        // Initialize all Bootstrap dropdowns
        const dropdownElements = document.querySelectorAll('.dropdown-toggle');
        dropdownElements.forEach(dropdownToggleEl => {
            new bootstrap.Dropdown(dropdownToggleEl);
        });
    });
</script>
