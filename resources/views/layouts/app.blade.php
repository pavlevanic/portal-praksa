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
        .app-page-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
        .app-page-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:1.5rem}
        .app-page-head .app-page-title{margin-bottom:0}
        .app-back{color:#26215c;font-weight:600;text-decoration:none}
        .app-back:hover{color:#6f42c1}
        .app-card{position:relative;border:1px solid #ecebf5;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 1px 2px rgba(38,33,92,.05),0 14px 30px -22px rgba(38,33,92,.3)}
        .app-card.card-body,.app-card>.card-body{padding:1.25rem}
        .app-card .card-header{background:#fff;border-bottom:1px solid #ecebf5;padding:1rem 1.25rem;font-weight:700;color:#26215c}
        .app-card .card-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
        .app-card .card-footer{background:#fff;border-top:1px solid #ecebf5;padding:.85rem 1.25rem}
        .app-card .list-group-item{padding:.85rem 1.25rem;border-color:#f1f0f8;transition:background .15s}
        .app-card .list-group-item:hover{background:#faf9fd}
        .app-card .text-muted,.app-muted,main .text-muted{color:#6b6a85!important}
        .app-card a{color:#26215c}
        .app-card a:hover{color:#6f42c1}
        .app-stat{border:1px solid #ecebf5;border-radius:16px;overflow:hidden;position:relative;background:#fff;box-shadow:0 1px 2px rgba(38,33,92,.05),0 14px 30px -22px rgba(38,33,92,.35);transition:transform .15s,box-shadow .15s}
        .app-stat:hover{transform:translateY(-2px);box-shadow:0 1px 2px rgba(38,33,92,.05),0 20px 36px -22px rgba(38,33,92,.45)}
        .app-stat::before{content:"";position:absolute;left:0;top:0;bottom:0;width:6px;background:var(--accent,#26215c)}
        .app-stat .card-body{padding:1.5rem 1rem}
        .app-stat .display-6{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;color:#26215c;letter-spacing:-.03em}
        .app-stat a{color:#6b6a85;font-weight:500;text-decoration:none}
        .app-stat a:hover{color:#26215c}
        .app-stat-projects{--accent:#26215c}
        .app-stat-teams{--accent:#ffd23f}
        .app-stat-logs{--accent:#6f42c1}
        .app-table{margin-bottom:0}
        .app-table thead th{background:#faf9fd;color:#26215c;font-weight:700;font-size:.82rem;text-transform:uppercase;letter-spacing:.03em;border-bottom:1px solid #ecebf5;padding:.85rem 1.15rem;white-space:nowrap}
        .app-table tbody td{padding:.9rem 1.15rem;border-color:#f1f0f8;vertical-align:middle}
        .app-table tbody tr{transition:background .15s}
        .app-table tbody tr:hover{background:#faf9fd}
        .app-table a{color:#26215c;font-weight:600}
        .app-table a:hover{color:#6f42c1}
        .app-btn{border-radius:999px;font-weight:600;transition:transform .15s,box-shadow .15s,background .15s,border-color .15s,color .15s}
        .app-btn.btn-primary{background:#26215c;border-color:#26215c;color:#fff;padding:.5rem 1.15rem}
        .app-btn.btn-sm.btn-primary{padding:.4rem 1rem}
        .app-btn.btn-primary:hover{background:#26215c;border-color:#26215c;color:#fff;transform:translateY(-1px);box-shadow:0 0 0 3px #ffd23f}
        .app-btn.btn-outline-secondary,.app-btn.btn-outline-primary{color:#26215c;border-color:#dcdaf0;background:#fff;padding:.48rem 1.1rem}
        .app-btn.btn-sm.btn-outline-secondary,.app-btn.btn-sm.btn-outline-primary{padding:.35rem .9rem}
        .app-btn.btn-outline-secondary:hover,.app-btn.btn-outline-primary:hover,.app-btn.btn-outline-secondary:active,.app-btn.btn-outline-primary:active{color:#26215c;background:#f4f3fb;border-color:#26215c;transform:translateY(-1px);box-shadow:0 0 0 3px rgba(255,210,63,.55)}
        .app-btn.btn-outline-danger{color:#7f1d1d;border-color:#f0c4c4;background:#fff;padding:.48rem 1.1rem}
        .app-btn.btn-sm.btn-outline-danger{padding:.35rem .9rem}
        .app-btn.btn-outline-danger:hover,.app-btn.btn-outline-danger:active{color:#7f1d1d;background:#fdecec;border-color:#7f1d1d;transform:translateY(-1px);box-shadow:0 0 0 3px rgba(255,210,63,.55)}
        .app-btn:focus-visible,.app-card a:focus-visible,.app-table a:focus-visible,.app-stat a:focus-visible,.app-back:focus-visible,.pagination .page-link:focus-visible,.form-check-input:focus-visible,.app-nav .navbar-toggler:focus-visible{outline:3px solid #ffd23f;outline-offset:2px;box-shadow:none}
        main .form-label{font-weight:600;color:#26215c}
        main .form-control,main .form-select{border-radius:12px;border-color:#dcdaf0;transition:border-color .15s,box-shadow .15s}
        main .form-control:focus,main .form-select:focus{border-color:#26215c;box-shadow:0 0 0 3px rgba(255,210,63,.55)}
        main .form-control.is-invalid:focus,main .form-select.is-invalid:focus{border-color:#dc3545;box-shadow:0 0 0 3px rgba(220,53,69,.25)}
        main .form-check-input:checked{background-color:#26215c;border-color:#26215c}
        main .form-check-input:focus{border-color:#26215c;box-shadow:0 0 0 3px rgba(255,210,63,.55)}
        main .badge,.app-badge{border-radius:999px;font-weight:700;padding:.4em .7em}
        .app-badge{background:#ffd23f;color:#26215c}
        .app-badge-present,main .badge.text-bg-success{background:#e8f6ee!important;color:#14532d!important}
        .app-badge-absent{background:#fdecec;color:#7f1d1d}
        .app-badge-upcoming,main .badge.text-bg-secondary{background:#ecebf5!important;color:#3a3958!important}
        main .badge.text-bg-dark{background:#26215c!important;color:#fff!important}
        main .form-text{color:#6b6a85}
        .app-badge-method{background:#f4f3fb;color:#26215c;border-radius:999px;font-weight:700;font-size:.75rem;padding:.2em .55em}
        .app-alert.alert-info{background:#f4f3fb;color:#26215c;border-left:6px solid #6f42c1}
        .app-alert .btn-close:focus-visible{outline:3px solid #ffd23f;outline-offset:2px}
        .pagination{gap:.25rem}
        .pagination .page-link{color:#26215c;border-color:#ecebf5;border-radius:10px}
        .pagination .page-item.active .page-link{background:#26215c;border-color:#26215c;color:#fff}
        .pagination .page-link:hover{background:#f4f3fb;color:#26215c;border-color:#dcdaf0}
        .app-nav a.navbar-text{text-decoration:none;transition:color .15s}
        .app-nav a.navbar-text:hover,.app-nav a.navbar-text:focus{color:#fff}
        .app-nav a.navbar-text:focus-visible{outline:3px solid #ffd23f;outline-offset:2px;border-radius:6px}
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
                        <li class="nav-item"><a class="nav-link" href="{{ route('mentor.meetings.index') }}">Termini</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.dashboard') }}">Početna</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('projects.index') }}">Projekti</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('teams.show') }}">Moj tim</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('logs.index') }}">Dnevnik prakse</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.meetings.index') }}">Prisustvo</a></li>
                    @endif
                </ul>
                <a href="{{ route('profile.edit') }}" class="navbar-text me-3" title="Moj profil">{{ auth()->user()->displayName() }} <span class="badge text-bg-secondary">{{ auth()->user()->roleLabel() }}</span></a>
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