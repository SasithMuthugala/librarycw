@extends('layouts.guest-ui')

@section('title','Login')

@section('content')
<style>

.login-wrap{
    width:100%;
    min-height:78vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding: 10px 0;
}
.login-card{
    width:100%;
    max-width:1200px;
    display:grid;
    grid-template-columns: 1fr 1fr;
    border-radius:22px;
    overflow:hidden;
    background:#fff;
    border:1px solid rgba(8,40,76,.08);
    box-shadow:0 20px 60px rgba(0,0,0,0.08);
}


.left{
    padding:56px 52px;
    background:linear-gradient(135deg,#ecfeff 0%,#dbeafe 100%);
    display:flex;
    flex-direction:column;
    justify-content:center;
}
.kicker{
    color:#0ea5e9;
    font-weight:900;
    letter-spacing:.2px;
}
.title{
    margin-top:12px;
    font-size:56px;
    font-weight:1100;
    color:#0f172a;
    line-height:1.05;
}
.sub{
    margin-top:12px;
    font-size:15px;
    color:#475569;
    max-width:460px;
}
.badges{
    margin-top:18px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
.badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 12px;
    border-radius:999px;
    background:rgba(255,255,255,.85);
    border:1px solid rgba(8,40,76,.10);
    font-weight:900;
    color:#0b1b2a;
    font-size:13px;
}


.right{
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#0ea5e9 0%,#2563eb 100%);
    padding: 56px 22px;
}
.right::before{
    content:"";
    position:absolute;
    left:-120px;
    top:0;
    width:240px;
    height:100%;
    background:#fff;
    transform:skewX(-20deg);
}

.hero{
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:1;
    pointer-events:none;
    padding: 40px;
}
.hero img{
    width:100%;
    max-width:560px;
    max-height:520px;
    object-fit:contain;
    filter:drop-shadow(0 22px 50px rgba(0,0,0,.25));
    mix-blend-mode:screen;
    opacity:.22; 
}


.form{
    position:relative;
    z-index:2;
    width:100%;
    max-width:420px;
    border-radius:20px;
    background:rgba(255,255,255,.92);
    border:1px solid rgba(255,255,255,.45);
    box-shadow:0 18px 50px rgba(0,0,0,.14);
    backdrop-filter: blur(8px);
    padding:22px;
}
.form h2{
    font-size:28px;
    font-weight:1100;
    margin-bottom:10px;
    color:#0b1b2a;
}
.muted{
    color:rgba(11,27,42,.65);
    font-weight:700;
    font-size:13px;
}
.label{
    display:block;
    margin:12px 0 6px;
    font-weight:1000;
    font-size:12px;
    color:rgba(11,27,42,.75);
}
.input{
    width:100%;
    padding:11px 12px;
    border-radius:14px;
    border:1px solid rgba(8,40,76,.12);
    background:rgba(255,255,255,.95);
}
.input:focus{
    outline:none;
    border-color: rgba(10,163,255,.45);
    box-shadow:0 0 0 4px rgba(10,163,255,.12);
}
.row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin:10px 0 14px;
    flex-wrap:wrap;
}
.link{
    color:#0b66ff;
    font-weight:1000;
}
.err{
    margin-top:6px;
    color:#b80000;
    font-weight:900;
    font-size:12px;
}
.btn{
    width:100%;
    padding:12px 16px;
    border-radius:14px;
    border:none;
    cursor:pointer;
    font-weight:1100;
    color:#fff;
    background: linear-gradient(135deg,#10b7ff,#1262ff);
    box-shadow:0 16px 34px rgba(18,98,255,.18);
    transition:.25s;
}
.btn:hover{opacity:.96; transform:translateY(-1px);}
.bottom{
    margin-top:12px;
    text-align:center;
}


@media(max-width:980px){
    .login-card{grid-template-columns:1fr;}
    .right{padding:36px 18px;}
    .left{padding:44px 22px;}
    .title{font-size:44px;}
    .hero img{opacity:.14;}
}
</style>

<div class="login-wrap">
    <div class="login-card">

        <div class="left">
            <div class="kicker">Creativity &amp; Services</div>
            <div class="title">WELCOME<br>BACK</div>
            <div class="sub">Sign in to access your dashboard and manage library records.</div>

           
        </div>

        <div class="right">

            <div class="hero">
                <img src="{{ asset('images/hero.jpg') }}" alt="Library">
            </div>

            <div class="form">
                <h2>Login</h2>
                <div class="muted">Enter your email and password to continue.</div>

                @if (session('status'))
                    <div class="muted" style="margin-top:10px;">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" style="margin-top:10px;">
                    @csrf

                    <label class="label">Email</label>
                    <input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email') <div class="err">{{ $message }}</div> @enderror

                    <label class="label">Password</label>
                    <input class="input" type="password" name="password" required>
                    @error('password') <div class="err">{{ $message }}</div> @enderror

                    <div class="row">
                        <label class="muted" style="display:flex; gap:8px; align-items:center;">
                            <input type="checkbox" name="remember" style="accent-color:#1262ff;">
                            Remember
                        </label>

                        @if (Route::has('password.request'))
                            <a class="link" href="{{ route('password.request') }}">Forgot?</a>
                        @endif
                    </div>

                    <button class="btn" type="submit">LOGIN ➜</button>

                    <div class="bottom muted">
                        Don’t have an account?
                        <a class="link" href="{{ route('register') }}">Register</a>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection
