<!--sidebar Codes-->
<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">

        <a class="sidebar-brand" href="{{ route('admin.admin_dashboard') }}">
            <span class="align-middle">Project Management<br>System</span>
        </a>

        <ul class="sidebar-nav">
            <!-- Section header -->
            <hr>
            <li class="sidebar-header">
                {{ auth()->user()->email ?? 'User' }}
                <br>
                <span class="d-flex align-items-center">
                    <span
                        style="
        display:inline-block;
        width:15px;
        height:15px;
        background:#28a745;
        border-radius:50%;
        margin-left:6px;
    "></span>
                    &nbsp;{{ auth()->user()->role ?? 'User' }}

                </span>
            </li>
            <hr>
            <li class="sidebar-header">
                Pages
            </li>

            <!-- Dashboard link -->
            <li class="sidebar-item active">
                <a class="sidebar-link" href="{{ route('admin.admin_dashboard') }}">
                    <i class="align-middle" data-feather="sliders"></i>
                    <span class="align-middle">Dashboard</span>
                </a>
            </li>

            <!-- Profile link -->
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('admin.admin_profile') }}">
                    <i class="align-middle" data-feather="user"></i>
                    <span class="align-middle">Profile</span>
                </a>
            </li>

            <!-- Users link -->
            @if (auth()->user()->role === 'admin')
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('admin.admin_users') }}">
                        <i class="align-middle" data-feather="log-in"></i>
                        <span class="align-middle">Users</span>
                    </a>
                </li>
            @endif

            <!-- Workspaces link -->
            @if (in_array(auth()->user()->role, ['admin', 'member']))
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('workspaces.index') }}">
                        <i class="align-middle" data-feather="grid"></i>
                        <span class="align-middle">Workspaces</span>
                    </a>
                </li>

                <!-- Boards link -->
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('boards.index') }}">
                        <i class="align-middle" data-feather="layout"></i>
                        <span class="align-middle">Boards</span>
                    </a>
                </li>

                <!-- Folders link -->
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('folders.index') }}">
                        <i class="align-middle" data-feather="folder"></i>
                        <span class="align-middle">Folders</span>
                    </a>
                </li>

                <!-- Tasks link -->
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('tasks.index') }}">
                        <i class="align-middle" data-feather="check-square"></i>
                        <span class="align-middle">Tasks</span>
                    </a>
                </li>

                <!-- Notifications link -->
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('notifications.index') }}">
                        <i class="align-middle" data-feather="bell"></i>
                        <span class="align-middle">Notifications</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>
</nav>

<!--sidebar Codes-->
