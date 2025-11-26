<!DOCTYPE html>
<html>
<head>
    <title>User Auth</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/">AuthApp</a>

        <div>
            <a href="/login" class="btn btn-light btn-sm">Login</a>
            <a href="/signup" class="btn btn-primary btn-sm">Signup</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    @yield('content')
</div>

</body>
</html>
