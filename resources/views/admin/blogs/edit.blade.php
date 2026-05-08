<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #0f172a; color: #e2e8f0; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .nav { display: flex; gap: 14px; margin-bottom: 24px; }
        .nav a { color: #38bdf8; text-decoration: none; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 12px; padding: 20px; }
        .field { display: grid; gap: 6px; margin-bottom: 14px; }
        input, textarea { border: 1px solid #334155; background: #0f172a; color: #e2e8f0; border-radius: 8px; padding: 10px; font: inherit; }
        textarea { min-height: 220px; }
        .btn { background: #2563eb; color: #fff; border: 0; border-radius: 8px; padding: 10px 14px; cursor: pointer; }
        .errors { color: #fca5a5; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.blogs.index') }}">Blogs</a>
        </div>
        <div class="card">
            <h1>Edit Blog</h1>
            @if ($errors->any())
                <div class="errors">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <form action="{{ route('admin.blogs.update', $blog) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="title">Title</label>
                    <input id="title" name="title" value="{{ old('title', $blog->title) }}" required>
                </div>
                <div class="field">
                    <label for="excerpt">Excerpt</label>
                    <input id="excerpt" name="excerpt" value="{{ old('excerpt', $blog->excerpt) }}">
                </div>
                <div class="field">
                    <label for="content">Content</label>
                    <textarea id="content" name="content" required>{{ old('content', $blog->content) }}</textarea>
                </div>
                <div class="field">
                    <label>
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }}>
                        Published
                    </label>
                </div>
                <button class="btn" type="submit">Update Blog</button>
            </form>
        </div>
    </div>
</body>
</html>
