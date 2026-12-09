<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal za stručnu praksu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body{background:#f6f5fb!important;color:#1b1a33}
        .app-nav{background:#26215c!important;box-shadow:0 10px 30px -20px rgba(38,33,92,.8)}
        .app-nav .navbar-brand{display:flex;align-items:center;gap:.6rem;font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em}
        .app-nav .navbar-brand::before{content:"";width:12px;height:12px;border-radius:50%;background:#ffd23f;box-shadow:8px 0 0 -2px rgba(255,255,255,.55)}
        .app-nav .nav-link{position:relative;color:rgba(255,255,255,.75);font-weight:500;transition:color .15s}
        .app-nav .nav-link:hover,.app-nav .nav-link:focus{color:#fff}
        .app-nav .nav-link::after{content:"";position:absolute;left:.5rem;right:.5rem;bottom:2px;height:2px;border-radius:2px;background:#ffd23f;transform:scaleX(0);transition:transform .15s}
        .app-nav .nav-link:hover::after{transform:scaleX(1)}
        .app-nav .navbar-text{color:rgba(255,255,255,.85)}
        .app-nav .badge.text-bg-secondary{background:#ffd23f!important;color:#26215c!important;border-radius:999px;font-weight:700;padding:.4em .7em}
        .app-nav .btn-outline-light{border-radius:999px;border-color:rgba(255,255,255,.4);padding:.3rem .9rem;transition:background .15s,color .15s,border-color .15s}
        .app-nav .btn-outline-light:hover{background:#ffd23f;border-color:#ffd23f;color:#26215c}
        .app-nav .btn:focus-visible,.app-nav .nav-link:focus-visible,.app-nav .navbar-brand:focus-visible{outline:3px solid #ffd23f;outline-offset:2px;box-shadow:none}
        .app-alert{border:0;border-radius:14px;box-shadow:0 14px 30px -22px rgba(38,33,92,.45)}
        .app-alert.alert-success{background:#e8f6ee;color:#14532d;border-left:6px solid #198754}
        .app-alert.alert-danger{background:#fdecec;color:#7f1d1d;border-left:6px solid #dc3545}
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 app-nav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Portal za stručnu praksu</a>
        @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">
                    @if(auth()->user()->isMentor())
                        <li class="nav-item"><a class="nav-link" href="{{ route('mentor.dashboard') }}">Pregled</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}">Projekti</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('mentor.teams.index') }}">Timovi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('mentor.logs.index') }}">Dnevnici</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.dashboard') }}">Početna</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}">Projekti</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('teams.show') }}">Moj tim</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('logs.index') }}">Dnevnik prakse</a></li>
                    @endif
                </ul>
                <span class="navbar-text me-3">{{ auth()->user()->name }} <span class="badge text-bg-secondary">{{ auth()->user()->roleLabel() }}</span></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Odjava</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show app-alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show app-alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>