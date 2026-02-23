@extends('layouts.guest-ui')
@php($hideTopBar = true)

@section('title','Online Library')

@section('content')
<style>
.hero-container{
    width:100%;
    min-height:80vh;
    display:flex;
    align-items:center;
    justify-content:center;
}
.hero-card{
    width:100%;
    max-width:1200px;
    display:grid;
    grid-template-columns:1fr 1fr;
    border-radius:20px;
    overflow:hidden;
    background:white;
    box-shadow:0 20px 60px rgba(0,0,0,0.08);
}

.hero-left{
    padding:60px;
    background:linear-gradient(135deg,#ecfeff 0%,#dbeafe 100%);
    display:flex;
    flex-direction:column;
    justify-content:center;
}
.hero-small{
    color:#0ea5e9;
    font-weight:700;
    margin-bottom:15px;
}
.hero-title{
    font-size:64px;
    font-weight:900;
    color:#0f172a;
    line-height:1.1;
}
.hero-text{
    margin-top:20px;
    font-size:16px;
    color:#475569;
    max-width:420px;
}

.hero-btns{
    margin-top:26px;
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}
.hero-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:12px 22px;
    border-radius:999px;
    font-weight:900;
    transition:.25s;
    border:1px solid rgba(8,40,76,.10);
    background:rgba(255,255,255,.9);
}
.hero-btn.primary{
    border:none;
    background:linear-gradient(135deg,#10b7ff,#1262ff);
    color:white;
    box-shadow:0 16px 34px rgba(18,98,255,.18);
}
.hero-btn:hover{transform:translateY(-1px); opacity:.96;}


.hero-right{
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#0ea5e9 0%,#2563eb 100%);
}

.hero-right::before{
    content:"";
    position:absolute;
    left:-120px;
    top:0;
    width:240px;
    height:100%;
    background:white;
    transform:skewX(-20deg);
    opacity:1;
}

.hero-image{
    max-width:90%;
    height:auto;
    position:relative;
    z-index:2;
    filter:drop-shadow(0 20px 40px rgba(0,0,0,0.2));
    mix-blend-mode:screen;
    opacity:.98;
}


@media(max-width:900px){
    .hero-card{grid-template-columns:1fr;}
    .hero-right{padding:40px;}
    .hero-left{padding:42px 22px;}
    .hero-title{font-size:42px;}
}
</style>

<div class="hero-container">
    <div class="hero-card">

        <div class="hero-left">
            <div class="hero-small">Creativity &amp; Services</div>

            <div class="hero-title">ONLINE<br>LIBRARY</div>

            <div class="hero-text">
                Manage books, members and loans with a clean modern system.
            </div>

            <div class="hero-btns">
                @auth
                    <a class="hero-btn primary" href="{{ route('dashboard') }}">Go to Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="hero-btn" type="submit">Logout</button>
                    </form>
                @else
                    <a class="hero-btn primary" href="{{ route('login') }}">Login</a>
                    <a class="hero-btn" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>

        <div class="hero-right">
            <img src="{{ asset('images/hero.jpg') }}" class="hero-image" alt="Library">
        </div>

    </div>
</div>
@endsection
