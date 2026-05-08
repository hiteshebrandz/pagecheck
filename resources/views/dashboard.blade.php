<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard</title>
    <style>
        :root {
            --bg: #0a0a0f;
            --surface: #12121a;
            --surface2: #1a1a26;
            --accent: #7b61ff;
            --accent2: #00e5c8;
            --text: #f0eff8;
            --muted: #8884a8;
            --border: rgba(123, 97, 255, 0.2);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'DM Sans', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        .layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar {
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 1.5rem 1rem;
        }
        .brand {
            font-size: 1.2rem;
            font-weight: 800;
            margin: 0 0 1.4rem;
        }
        .brand span { color: var(--accent); }
        .menu { display: grid; gap: 0.5rem; }
        .menu a {
            text-decoration: none;
            color: var(--text);
            padding: 0.7rem 0.9rem;
            border-radius: 9px;
            border: 1px solid transparent;
            display: block;
        }
        .menu a:hover { border-color: var(--border); background: rgba(123, 97, 255, 0.08); }
        .content { padding: 1.8rem; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .btn {
            border: 0;
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            padding: 0.62rem 0.95rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .card {
            background: linear-gradient(160deg, var(--surface), var(--surface2));
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1rem;
        }
        .muted { color: var(--muted); font-size: 0.9rem; }
        .status { color: var(--accent2); margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            text-align: left;
            padding: 0.75rem 0.6rem;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }
        .form-wrap { margin-top: 1rem; display: none; }
        .form-wrap.show { display: block; }
        .field { display: grid; gap: 0.35rem; margin-bottom: 0.8rem; }
        .field label { color: var(--muted); font-size: 0.85rem; }
        .field input, .field textarea {
            border: 1px solid var(--border);
            background: #10101a;
            color: var(--text);
            padding: 0.66rem 0.75rem;
            border-radius: 8px;
            font: inherit;
        }
        .field textarea { min-height: 160px; }
        .actions { display: flex; gap: 0.5rem; }
        .btn-danger { background: #e11d48; }
        @media (max-width: 960px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar { border-right: 0; border-bottom: 1px solid var(--border); }
        }
    </style>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <h1 class="brand">Admin<span>.</span></h1>
            <nav class="menu">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="#blogs-table">Blogs</a>
                <a href="{{ route('portfolio') }}" target="_blank">View Portfolio</a>
            </nav>
            <div style="margin-top: 1.2rem;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn" style="width:100%;">Logout</button>
                </form>
            </div>
        </aside>

        <main class="content">
            <div class="header">
                <div>
                    <h2 style="margin:0;">Dashboard</h2>
                    <p class="muted" style="margin: 0.35rem 0 0;">Manage blogs and publish them to portfolio frontend.</p>
                </div>
                <button id="toggleAddBlog" class="btn" type="button">Add Blog</button>
            </div>

            @if (session('status'))
                <p class="status">{{ session('status') }}</p>
            @endif

            <section id="add-blog-form" class="card form-wrap">
                <h3 style="margin-top:0;">Add Blog</h3>
                <form method="POST" action="{{ route('admin.blogs.store') }}">
                    @csrf
                    <div class="field">
                        <label for="title">Title</label>
                        <input id="title" name="title" value="{{ old('title') }}" required>
                    </div>
                    <div class="field">
                        <label for="excerpt">Excerpt</label>
                        <input id="excerpt" name="excerpt" value="{{ old('excerpt') }}">
                    </div>
                    <div class="field">
                        <label for="content">Content</label>
                        <textarea id="content" name="content" required>{{ old('content') }}</textarea>
                    </div>
                    <div class="field">
                        <label>
                            <input type="checkbox" name="is_published" value="1" checked>
                            Publish now
                        </label>
                    </div>
                    <button class="btn" type="submit">Save Blog</button>
                </form>
            </section>

            <section id="blogs-table" class="card" style="margin-top:1rem;">
                <h3 style="margin-top:0;">All Blogs</h3>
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
                                    <div class="actions">
                                        <a class="btn" href="{{ route('admin.blogs.edit', $blog) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" onsubmit="return confirm('Delete this blog?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="muted">No blogs yet. Click Add Blog to create one.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script>
        const addBlogForm = document.getElementById('add-blog-form');
        const toggleButton = document.getElementById('toggleAddBlog');
        toggleButton.addEventListener('click', () => {
            addBlogForm.classList.toggle('show');
        });
    </script>
</body>
</html>
