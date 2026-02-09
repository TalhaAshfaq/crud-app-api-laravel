<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | JSYS Tech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        }

        .hero {
            min-height: 85vh;
        }

        .hero h1 span {
            color: #0dcaf0;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">JSYS Tech</a>

        <div class="ms-auto">
            <a class="btn btn-outline-light me-2" href="{{ route('login') }}">Login</a>
            <a class="btn btn-info text-dark" href="{{ route('register') }}">Register</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="container hero d-flex align-items-center justify-content-center text-center text-white">
    <div>
        <h1 class="display-3 fw-bold mb-3">
            Welcome to <span>JSYS Tech</span>
        </h1>

        <p class="lead mb-4">
            A simple, secure and powerful CRUD Application built with Laravel & PostgreSQL.
        </p>

        <div>
            <a href="{{ route('register') }}" class="btn btn-info btn-lg me-2">
                Get Started
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                Login
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
