<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student CRUD App</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            background-color: #f4f6f8;
            color: #222;
        }

        .navbar {
            background-color: #1f2937;
            color: white;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
            font-size: 24px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 32px;
            color: #111827;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn:hover {
            opacity: 0.85;
            transform: scale(1.03);
        }

        .btn-primary {
            background-color: #2563eb;
        }

        .btn-success {
            background-color: #16a34a;
        }

        .btn-warning {
            background-color: #f59e0b;
            color: #111;
        }

        .btn-danger {
            background-color: #dc2626;
        }

        .btn-info {
            background-color: #0891b2;
        }

        .btn-secondary {
            background-color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            overflow: hidden;
            border-radius: 10px;
        }

        thead {
            background-color: #111827;
            color: white;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:hover {
            background-color: #f1f5f9;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #374151;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 5px rgba(37, 99, 235, 0.4);
        }

        .form-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .alert {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 8px;
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background-color: #1f2937;
            color: white;
            margin-top: 60px;
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 10px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Student CRUD App</h2>
        <a href="/">Home</a>
    </div>

    <div class="container">
        @yield('content')
    </div>

    <div class="footer">
        <p>© 2026 Student CRUD App | Laravel Project</p>
    </div>

    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete this student?");
        }

        function validateStudentForm() {
            let name = document.getElementById("name").value.trim();
            let email = document.getElementById("email").value.trim();
            let course = document.getElementById("course").value.trim();

            if (name === "") {
                alert("Please enter student name");
                return false;
            }

            if (email === "") {
                alert("Please enter email address");
                return false;
            }

            if (!email.includes("@")) {
                alert("Please enter a valid email address");
                return false;
            }

            if (course === "") {
                alert("Please enter course name");
                return false;
            }

            return true;
        }
    </script>

</body>
</html>