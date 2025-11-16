
<script src="{{ asset('js/app.js') }}"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables  -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<!--data table scripts-->
<script>
    $(document).ready(function () {

        // Users
        if ($.fn.DataTable.isDataTable('#usersTable')) {
            $('#usersTable').DataTable().destroy();
        }
        $('#usersTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: 5 }]
        });

        // Folders
        if ($.fn.DataTable.isDataTable('#foldersTable')) {
            $('#foldersTable').DataTable().destroy();
        }
        $('#foldersTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: 4 }]
        });

        // Workspaces
        if ($.fn.DataTable.isDataTable('#workspacesTable')) {
            $('#workspacesTable').DataTable().destroy();
        }
        $('#workspacesTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: 3 }]
        });

        // Boards
        if ($.fn.DataTable.isDataTable('#boardsTable')) {
            $('#boardsTable').DataTable().destroy();
        }
        $('#boardsTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[0, 'asc']],
            columnDefs: [{ orderable: false, targets: 4 }]
        });

    });
</script>



<!--tasks drak and drop -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.task-list').forEach(list => {
            new Sortable(list, {
                group: 'tasks',
                animation: 150,
                onEnd: function (evt) {
                    const taskId = evt.item.dataset.taskId;
                    const folderId = evt.to.closest('.folder-column').dataset.folderId;

                    fetch(`/admin/tasks/${taskId}/move`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ folder_id: folderId })
                    });
                }
            });
        });

    });
</script>



<!--charts-->
@if(isset($board))
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Line
        const lineCtx = document.getElementById('chartjs-dashboard-line');
        if (lineCtx) {
            new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
                    datasets: [{
                        label: "Tasks Completed",
                        data: [12,19,10,17,20,15,22,25,18,30,27,35],
                        backgroundColor: 'rgba(54,162,235,0.2)',
                        borderColor: 'rgba(54,162,235,1)',
                        borderWidth: 2,
                        fill: true
                    }]
                }
            });
        }

        // Pie
        const pieCtx = document.getElementById('chartjs-dashboard-pie');
        if (pieCtx) {
            new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: ['Pending', 'In Progress', 'Done'],
                    datasets: [{
                        data: [
                            {{ $board->folders->sum(fn($f) => $f->tasks->where('status','pending')->count()) }},
                            {{ $board->folders->sum(fn($f) => $f->tasks->where('status','in progress')->count()) }},
                            {{ $board->folders->sum(fn($f) => $f->tasks->where('status','done')->count()) }}
                        ],
                        backgroundColor: ['#ffc107', '#17a2b8', '#28a745']
                    }]
                }
            });
        }

        // Bar
        const barCtx = document.getElementById('chartjs-dashboard-bar');
        if (barCtx) {
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
                    datasets: [{
                        label: 'Tasks Created',
                        data: [5,7,6,9,10,8,12,14,15,13,18,20],
                        backgroundColor: '#007bff'
                    }]
                }
            });
        }

    });
</script>
@endif



<script>
    // Show / Hide
    function showForm(formId) {
        document.querySelectorAll('.auth-form').forEach(f => f.classList.add('d-none'));
        document.getElementById(formId).classList.remove('d-none');
    }

    // Toggle password 
    document.addEventListener('DOMContentLoaded', () => {
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        if (togglePassword && password) {
            togglePassword.addEventListener('click', function () {
                const type = password.type === 'password' ? 'text' : 'password';
                password.type = type;
                this.innerHTML = type === 'password'
                    ? '<i class="bi bi-eye"></i>'
                    : '<i class="bi bi-eye-slash"></i>';
            });
        }
    });
</script>
