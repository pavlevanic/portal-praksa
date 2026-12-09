@extends('layouts.app')

@section('title', 'Prijava')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&display=swap" rel="stylesheet">
<style>
.login-card{position:relative;border:1px solid #ecebf5;border-radius:16px;overflow:hidden;background:#fff;box-shadow:0 1px 2px rgba(38,33,92,.05),0 14px 30px -22px rgba(38,33,92,.35)}
.login-card::before{content:"";position:absolute;left:0;right:0;top:0;height:6px;background:linear-gradient(90deg,#26215c 0 50%,#ffd23f 50% 75%,#6f42c1 75% 100%)}
.login-card .card-body{padding-top:2.25rem!important}
.login-title{font-family:'Bricolage Grotesque',system-ui,sans-serif;font-weight:700;letter-spacing:-.02em;color:#26215c}
.login-card .text-muted{color:#6b6a85!important}
.login-card .btn{border-radius:12px;font-weight:600;padding:.75rem 1rem;transition:transform .15s,box-shadow .15s,background .15s,border-color .15s}
.login-card .btn-dark{background:#24292f;border-color:#24292f}
.login-card .btn-dark:hover{background:#24292f;border-color:#24292f;transform:translateY(-1px);box-shadow:0 0 0 3px #ffd23f}
.login-card .btn:focus-visible{outline:3px solid #ffd23f;outline-offset:2px;box-shadow:none}
.login-card hr{border-color:#ecebf5;opacity:1;margin:1.5rem 0 1rem}
.login-card .btn-outline-primary{color:#26215c;border-color:#dcdaf0;background:#fff;border-radius:999px;font-weight:500;padding:.55rem .85rem}
.login-card .btn-outline-primary:hover,.login-card .btn-outline-primary:active{color:#26215c;background:#f4f3fb;border-color:#26215c}
.login-card .btn-outline-secondary{color:#6f42c1;border-color:#e2d8f5;background:#fff;border-radius:999px;font-weight:500;padding:.55rem .85rem}
.login-card .btn-outline-secondary:hover,.login-card .btn-outline-secondary:active{color:#6f42c1;background:#f7f2fd;border-color:#6f42c1}
</style>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card login-card">
            <div class="card-body p-4 text-center">
                <h1 class="h4 mb-3 login-title">Prijava</h1>
                <p class="text-muted">Prijavite se putem GitHub naloga.</p>
                <a href="{{ route('auth.github.redirect') }}" class="btn btn-dark w-100">Prijavi se preko GitHub-a</a>

                @if(app()->environment('local') && !empty($devUsers) && count($devUsers))
                    <hr>
                    <p class="small text-muted mb-2">Razvojna prijava</p>
                    <div class="d-grid gap-2">
                        @foreach($devUsers as $devUser)
                            <form method="POST" action="{{ route('auth.dev.login', $devUser) }}">
                                @csrf
                                <button class="btn w-100 {{ $devUser->isMentor() ? 'btn-outline-secondary' : 'btn-outline-primary' }}">
                                    {{ $devUser->roleLabel() }}: {{ $devUser->name }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection