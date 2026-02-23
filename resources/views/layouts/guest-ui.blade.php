<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>@yield('title','Online Library')</title>

<style>
:root{
    --bg:#f3f7fb;
    --card:rgba(255,255,255,0.92);
    --text:#0b1b2a;
    --muted:rgba(11,27,42,.65);
    --blue1:#0aa3ff;
    --blue2:#1b66ff;
    --teal1:#32f0e6;
    --line:rgba(8,40,76,.08);
    --shadow:0 18px 50px rgba(13,50,100,.10);
    --r:18px;
}
*{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu;}
body{
    background:
        radial-gradient(1400px 650px at 12% 8%, rgba(50,240,230,.22), transparent 60%),
        radial-gradient(1100px 560px at 88% 18%, rgba(10,163,255,.18), transparent 55%),
        var(--bg);
    color:var(--text);
}
a{color:inherit;text-decoration:none;}
.container{
    min-height:100vh;
    display:flex;
    align-items:flex-start;
    justify-content:center;
    padding:22px 18px 40px;
}
.shell{
    width: min(1280px, 100%);
    background: var(--card);
    border:1px solid var(--line);
    box-shadow: var(--shadow);
    border-radius: 26px;
    overflow:hidden;
}
.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 18px;
    background: linear-gradient(135deg, rgba(50,240,230,.18), rgba(10,163,255,.12));
    border-bottom:1px solid var(--line);
}
.brand{
    display:flex; gap:10px; align-items:center;
    font-weight:900;
}
.badge{
    width:38px;height:38px;border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    background: rgba(255,255,255,.7);
    border:1px solid var(--line);
}
.navright{display:flex; gap:10px; flex-wrap:wrap; align-items:center;}
.btnx{
    display:inline-flex;align-items:center;justify-content:center;
    padding:10px 14px;border-radius:14px;
    background: linear-gradient(135deg, var(--blue1), var(--blue2));
    color:#fff;border:none;cursor:pointer;
    font-weight:900;
}
.btnx:hover{opacity:.95; transform: translateY(-1px);}
.btn-soft{
    background: rgba(255,255,255,.80);
    color:#08305a;
    border:1px solid var(--line);
}
.content{ padding:20px; }

/* generic form styles */
.input, select, textarea{
    width:100%;
    padding:11px 12px;
    border-radius:14px;
    border:1px solid var(--line);
    background: rgba(255,255,255,.9);
}
.input:focus, select:focus, textarea:focus{
    border-color: rgba(10,163,255,.45);
    box-shadow: 0 0 0 4px rgba(10,163,255,.12);
    outline:none;
}
</style>
</head>

<body>
@php
    $hideTopBar = $hideTopBar ?? false;
@endphp

<div class="container">
    <div class="shell">

        @if(!$hideTopBar)
        <div class="top">
            <a href="{{ route('home') }}" class="brand">
                <div class="badge">📚</div>
                <div>
                    <div>ONLINE LIBRARY</div>
                    <div style="font-size:12px; font-weight:800; color:rgba(11,27,42,.65);">Creativity &amp; Services</div>
                </div>
            </a>

            <div class="navright">
                <a class="btnx btn-soft" href="{{ route('home') }}">🏠 Home</a>

                @auth
                    <a class="btnx" href="{{ route('dashboard') }}">🚀 Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button class="btnx btn-soft" type="submit">🚪 Logout</button>
                    </form>
                @else
                    <a class="btnx" href="{{ route('login') }}">🔐 Login</a>
                    <a class="btnx btn-soft" href="{{ route('register') }}">📝 Register</a>
                @endauth
            </div>
        </div>
        @endif

        <div class="content">
            @yield('content')
        </div>

    </div>
</div>
</body>
</html>
