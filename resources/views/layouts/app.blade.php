<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'URL Shortener')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f5f5f5; color: #333; }
        nav {
            background: #2d6a9f;
            color: white;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav a { color: white; text-decoration: none; margin-left: 16px; }
        nav a:hover { text-decoration: underline; }
        .brand { font-size: 1.2rem; font-weight: bold; color: white; text-decoration: none; }
        .container { max-width: 960px; margin: 30px auto; padding: 0 16px; }
        .card { background: white; border: 1px solid #ddd; border-radius: 4px; padding: 24px; margin-bottom: 20px; }
        h1, h2, h3 { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        th { background: #f0f0f0; font-weight: bold; }
        .btn { display: inline-block; padding: 8px 16px; background: #2d6a9f; color: white; border: none; border-radius: 3px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
        .btn:hover { background: #245a8e; }
        .btn-sm { padding: 4px 10px; font-size: 0.8rem; }
        .btn-danger { background: #c0392b; }
        .btn-danger:hover { background: #a93226; }
        .btn-secondary { background: #888; }
        input[type=text], input[type=email], input[type=password], input[type=url], select {
            width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 3px;
            margin-top: 4px; margin-bottom: 12px; font-size: 0.95rem;
        }
        label { font-size: 0.9rem; font-weight: bold; }
        .alert { padding: 10px 16px; border-radius: 3px; margin-bottom: 16px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .error-text { color: #c0392b; font-size: 0.82rem; margin-top: -8px; margin-bottom: 8px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: bold; }
        .badge-admin { background: #ffd700; color: #333; }
        .badge-member { background: #b3d9ff; color: #333; }
        .badge-superadmin { background: #2d6a9f; color: white; }
        .badge-sales { background: #d4f1d4; color: #333; }
        .badge-manager { background: #ffe4b5; color: #333; }
        .text-muted { color: #888; font-size: 0.85rem; }
        .mt-2 { margin-top: 8px; }
        .flex { display: flex; gap: 12px; align-items: center; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('dashboard') }}" class="brand">🔗 URL Shortener</a>
        <div>
            @auth
                <span>{{ Auth::user()->name }}</span>
                <span class="badge badge-{{ Auth::user()->role }}">{{ Auth::user()->role }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" style="background:none;border:none;color:white;cursor:pointer;margin-left:16px;">
                        Logout →
                    </button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0;padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
