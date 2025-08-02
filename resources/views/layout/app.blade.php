<!DOCTYPE html>
<html>
<head>
    <title>Voice Assistant</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- ✅ Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- ✅ Beautiful Responsive Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="{{ route('home') }}">🎙️ VoiceApp</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link{{ request()->routeIs('home') ? ' active' : '' }}" href="{{ route('home') }}">Home</a>
        </li>
        {{-- <li class="nav-item">
          <a class="nav-link{{ request()->routeIs('dashboard') ? ' active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        </li> --}}
        <li class="nav-item">
          <a class="nav-link{{ request()->routeIs('login') ? ' active' : '' }}" href="{{ route('login') }}">Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ Voice Command Display -->
<p id="spoken-command" class="text-success fw-bold p-2 text-center"></p>
<hr class="my-0">

<!-- ✅ Main Content -->
<div class="container mt-4">
    @yield('content')
</div>

<!-- ✅ Bootstrap JS (for navbar toggling on mobile) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@yield('voice-script')
</body>
</html>
