<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student CRUD App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        .page-title {
            font-weight: 700;
            color: #212529;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }

        .table thead {
            background: #212529;
            color: white;
        }

        .table tbody tr:hover {
            background-color: #f1f5ff;
        }

        .btn {
            border-radius: 8px;
        }

        .footer {
            background: #212529;
            color: white;
            padding: 15px;
            margin-top: 50px;
            text-align: center;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-mortarboard-fill"></i> Student CRUD App
        </a>
    </div>
</nav>

<div class="container mt-5">
    @yield('content')
</div>

<div class="footer">
    <p class="mb-0">© {{ date('Y') }} Student CRUD App | Laravel Project</p>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>