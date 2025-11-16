<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tasks Report</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>All Tasks Report</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Board</th>
                <th>Folder</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Created By</th>
                <th>Attachments</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->board->name ?? '-' }}</td>
                    <td>{{ $task->folder->name ?? '-' }}</td>
                    <td>{{ ucfirst(str_replace('-', ' ', $task->status)) }}</td>
                    <td>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '-' }}</td>
                    <td>{{ $task->creator->name ?? '-' }}</td>
                    <td>
                        @if($task->attachments && $task->attachments->count())
                            {{ $task->attachments->pluck('file_path')->map(fn($f) => basename($f))->join(', ') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
