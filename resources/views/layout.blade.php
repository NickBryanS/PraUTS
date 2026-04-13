<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        nav { background: #333; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; text-decoration: none; margin-left: 15px; }
        nav a:hover { text-decoration: underline; }
        .container { max-width: 900px; margin: 20px auto; padding: 0 20px; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        table th { background: #333; color: white; }
        input, textarea, select { padding: 8px; margin: 5px 0 15px 0; width: 100%; box-sizing: border-box; }
        button, .btn { padding: 8px 16px; cursor: pointer; border: none; border-radius: 4px; text-decoration: none; display: inline-block; color: white; }
        .btn-primary { background: #007bff; }
        .btn-danger { background: #dc3545; }
        .btn-success { background: #28a745; }
        .btn-sm { padding: 4px 10px; font-size: 13px; }
    </style>
</head>
<body>
    <nav>
        <div><a href="/" style="font-size: 18px; font-weight: bold;">E-Commerce</a></div>
        <div>
            <a href="/">Home</a>
            <a href="/cart">Keranjang
                @php $cartCount = count(session('cart', [])); @endphp
                @if($cartCount > 0) ({{ $cartCount }}) @endif
            </a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="/admin/products">Admin Panel</a>
                @endif
                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="background:none; color:white; border:none; cursor:pointer; font-size:16px;">Logout ({{ auth()->user()->name }})</button>
                </form>
            @else
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
