<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Blogs</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #0f172a; color: #e2e8f0; }
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .nav { display: flex; gap: 14px; margin-bottom: 24px; }
        .nav a { color: #38bdf8; text-decoration: none; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 12px; padding: 18px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #334155; vertical-align: top; }
        .btn { display: inline-block; padding: 8px 12px; border-radius: 8px; text-decoration: none; border: 0; cursor: pointer; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .muted { color: #94a3b8; font-size: 14px; }
        form { display: inline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.blogs.index') }}">Blogs</a>
            <a href="{{ route('portfolio') }}">Portfolio</a>
        </div>

        <div class="card">
            <div class="topbar">
                <h1 style="margin: 0;">Blogs</h1>
                <a class="btn btn-primary" href="{{ route('admin.blogs.create') }}">Add Blog</a>
            </div>

            @if (session('status'))
                <p class="muted">{{ session('status') }}</p>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Excerpt</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($blogs as $blog)
                        <tr>
                            <td>{{ $blog->title }}</td>
                            <td class="muted">{{ $blog->excerpt ?: '-' }}</td>
                            <td>{{ $blog->is_published ? 'Published' : 'Draft' }}</td>
                            <td>
                                <a class="btn btn-primary" href="{{ route('admin.blogs.edit', $blog) }}">Edit</a>
                                <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" onsubmit="return confirm('Delete this blog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted">No blogs added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
