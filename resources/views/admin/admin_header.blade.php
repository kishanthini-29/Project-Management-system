<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Responsive Admin & Dashboard Template based on Bootstrap 5">
    <meta name="author" content="AdminKit">
    <meta name="keywords"
        content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

    <link rel="preconnect" href="https://fonts.gstatic.com">

    <link rel="shortcut icon" href="{{ asset('img/icons/icon-48x48.png') }}" />
    <link rel="canonical" href="https://demo-basic.adminkit.io/" />

    <title>Project Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Feather Icons -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

    <!-- Font Awesome (CDN, avoids CORS issues) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3fDscuD...YOUR-INTEGRITY-HASH..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- App CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!--css styles external--->
    <style>
        .folder-column {
            flex-shrink: 0;
        }

        .task-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .task-list {
            max-height: 70vh;
            overflow-y: auto;
        }

        .task-list::-webkit-scrollbar {
            width: 6px;
        }

        .task-list::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 3px;
        }

        #chartjs-dashboard-line,
        #chartjs-dashboard-pie,
        #chartjs-dashboard-bar {
            width: 100% !important;
            height: 300px !important;
        }

        .card-header {
            border-radius: 0.5rem 0.5rem 0 0;
        }

        input,
        select {
            border-radius: 0.35rem;
        }

        .card-header {
            border-radius: 0.5rem 0.5rem 0 0;
        }

        input,
        select {
            border-radius: 0.35rem;
        }

        .card-header {
            border-radius: 0.5rem 0.5rem 0 0;
        }

        input,
        select {
            border-radius: 0.35rem;
        }

        .task-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .task-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            border-radius: 0.5rem 0.5rem 0 0;
        }

        input,
        select,
        textarea {
            border-radius: 0.35rem;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.07) !important;
            cursor: pointer;
        }

        .badge {
            padding: 8px 12px;
            font-size: 0.85rem;
        }


        .btn-sm.shadow-sm {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
        }


        .card table {
            margin-bottom: 0;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.1);
        }

        .badge {
            font-size: 0.85rem;
            padding: 0.35em 0.65em;
        }
    </style>
</head>
