<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal za stručnu praksu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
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
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>