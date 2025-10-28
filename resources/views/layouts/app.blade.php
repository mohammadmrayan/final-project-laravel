<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SmartMeal</title>
  <!-- Bootstrap 5 via CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .navbar { background:#ff6600; }
    .navbar .nav-link, .navbar .navbar-brand { color:#fff !important; font-weight:600; }
    .card { border-radius:14px; box-shadow:0 6px 16px rgba(0,0,0,.08); }
    .card img { height:200px; object-fit:cover; border-top-left-radius:14px; border-top-right-radius:14px; }
    footer { background:#ff6600; color:#fff; margin-top:40px; padding:16px 0; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">🍽️ SmartMeal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">Cart ({{ count(session('cart',[])) }})</a></li>
        @guest
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
        @else
          <li class="nav-item"><span class="nav-link">Hi, {{ auth()->user()->name }}</span></li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf
              <button class="btn btn-sm btn-light">Logout</button>
            </form>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>

<main class="py-4">
  @if(session('success'))
    <div class="container"><div class="alert alert-success">{{ session('success') }}</div></div>
  @endif
  @yield('content')
</main>

<footer class="text-center">
  <div class="container">&copy; 2025 SmartMeal</div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
