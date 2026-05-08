<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #e2e8f0;
        }
        .container {
            max-width: 900px;
            margin: 60px auto;
            padding: 0 20px;
        }
        .card {
            background: #1e293b;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #334155;
        }
        .menu {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        a {
            color: #38bdf8;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="menu">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.blogs.index') }}">Blogs</a>
            <a href="{{ route('portfolio') }}">Portfolio</a>
        </div>
        <div class="card">
            <h1>Admin Dashboard</h1>
            <p>You are logged in as admin: <strong>{{ auth()->user()->email }}</strong></p>
            <p><a href="{{ url('/') }}">Go to portfolio</a></p>
        </div>
    </div>
</body>
</html>
