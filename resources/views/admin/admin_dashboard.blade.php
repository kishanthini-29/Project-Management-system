@csrf
@include('admin.admin_header')

<div class="wrapper">
    @include('admin.admin_sidebar')

    <div class="main">
        @include('admin.admin_navbar')

        <div class="container mt-4">

            <div class="row mb-4">

                <div class="col-md-3">
                    <div class="card text-center p-3 shadow-sm bg-primary text-white">
                        <h5>Total Folders</h5>
                        <h3>{{ $board?->folders->count() ?? 0 }}</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center p-3 shadow-sm bg-info text-dark">
                        <h5>Total Tasks</h5>
                        <h3>{{ $board?->folders->sum(function ($f) {return $f->tasks->count();}) ?? 0 }}</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center p-3 shadow-sm bg-success text-white">
                        <h5>Completed Tasks</h5>
                        <h3>{{ $board?->folders->sum(function ($f) {return $f->tasks->where('status', 'done')->count();}) ?? 0 }}
                        </h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center p-3 shadow-sm bg-warning text-dark">
                        <h5>Pending Tasks</h5>
                        <h3>{{ $board?->folders->sum(function ($f) {return $f->tasks->where('status', '!=', 'done')->count();}) ?? 0 }}
                        </h3>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="card text-center p-3 shadow-sm bg-warning text-dark">
                        <h5>Users</h5>
                        <h3>{{ \App\Models\User::count() }}</h3>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="card text-center p-3 shadow-sm bg-primary text-white">
                        <h5>Workspaces</h5>
                        <h3>{{ \App\Models\Workspace::count() }}</h3>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="card text-center p-3 shadow-sm bg-info text-white">
                        <h5>Folders</h5>
                        <h3>{{ $board?->folders->count() ?? 0 }}</h3>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="card text-center p-3 shadow-sm bg-danger text-white">
                        <h5>Notifications</h5>
                        <h3>{{ \App\Models\Notification::count() }}</h3>
                    </div>
                </div>

            </div>


            <h2 class="mb-4 text-center text-dark fw-bold p-3"
                style="background: linear-gradient(135deg, #ffffff, #ffffff); border-radius: 10px;">
                {{ $board?->name ?? 'Kanban Board' }}
            </h2>

            <!-- Kanban view -->
            <div class="kanban-wrapper d-flex flex-row overflow-auto mt-4" style="gap: 25px; padding-bottom: 20px;">

                @if ($board?->folders && $board->folders->count() > 0)
                    @foreach ($board->folders as $folder)
                        <div class="kanban-column shadow-sm"
                            style="
                    width: 310px;
                    min-width: 280px;
                    background: #f7f9fc;
                    border-radius: 14px;
                    padding: 18px;
                    border: 1px solid #dfe6e9;
                ">

                            <!-- Column Header -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-semibold m-0" style="color: #2d3436;">{{ $folder->name }}</h5>
                                <span class="badge bg-primary" style="font-size: 14px;">
                                    {{ $folder->tasks->count() }}
                                </span>
                            </div>

                            <!-- Task List -->
                            <div class="task-list" id="folder-{{ $folder->id }}">

                                @foreach ($folder->tasks as $task)
                                    <div class="kanban-task card p-3 mb-3 border-0" data-task-id="{{ $task->id }}"
                                        style="
                                background: #ffffff;
                                border-radius: 12px;
                                border-left: 6px solid #4b7bec;
                                cursor: grab;
                                transition: 0.2s;
                                box-shadow: 0 2px 6px rgba(0,0,0,0.08);
                             "
                                        onmouseover="this.style.transform='scale(1.02)'"
                                        onmouseout="this.style.transform='scale(1)'">

                                        <h6 class="fw-semibold text-dark">{{ $task->title }}</h6>
                                        <p class="small text-muted mb-2">{{ $task->description }}</p>

                                        <div class="d-flex justify-content-between align-items-center">

                                            <span
                                                class="badge
                                    @if ($task->status == 'pending') bg-warning text-dark
                                    @elseif($task->status == 'in progress') bg-info
                                    @elseif($task->status == 'done') bg-success @endif
                                ">
                                                {{ ucfirst($task->status) }}
                                            </span>

                                            @if ($task->due_date)
                                                <span class="small text-muted">
                                                    <i class="bi bi-calendar-event"></i> {{ $task->due_date }}
                                                </span>
                                            @endif
                                        </div>

                                    </div>
                                @endforeach

                                <a href="{{ route('tasks.create') }}" class="btn btn-outline-primary w-100 mt-2"
                                    style="border-radius: 8px;">
                                    + Add Task
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-muted">No folders found.</div>
                @endif

                <a href="{{ route('folders.create') }}"
                    class="kanban-add-column d-flex align-items-center justify-content-center text-decoration-none"
                    style="
            width: 280px;
            min-width: 250px;
            background: #dfe6e9;
            border-radius: 14px;
            color: #2d3436;
            border: 2px dashed #95a5a6;
            font-weight: 500;
            transition: 0.2s;
        "
                    onmouseover="this.style.background='#c8d6e5'" onmouseout="this.style.background='#dfe6e9'">
                    + Add Folder
                </a>
            </div>


            <!-- Charts -->
            <div class="row mt-5">
                <div class="col-md-6">
                    <div class="card p-3 shadow-sm">
                        <h5>Tasks Overview</h5>
                        <canvas id="chartjs-dashboard-line"></canvas>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h5>Task Status Pie</h5>
                        <canvas id="chartjs-dashboard-pie"></canvas>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h5>Monthly Tasks</h5>
                        <canvas id="chartjs-dashboard-bar"></canvas>
                    </div>
                </div>
            </div>

        </div>
        @include('admin.admin_footer')

    </div>
</div>

@include('admin.admin_script')
