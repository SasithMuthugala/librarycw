<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>@yield('title','Online Library')</title>

<style>

:root{
    --bg: #f3f7fb;
    --card: rgba(255,255,255,0.78);
    --card2: rgba(255,255,255,0.92);
    --text: #0b1b2a;
    --muted: rgba(11,27,42,.65);

    --blue1:#0aa3ff; 
    --blue2:#1b66ff;  
    --teal1:#32f0e6;  
    --teal2:#a7fff7;   

    --line: rgba(8, 40, 76, .08);
    --shadow: 0 18px 50px rgba(13, 50, 100, .10);
    --shadow2: 0 10px 25px rgba(13, 50, 100, .08);
    --r: 18px;
}


*{ box-sizing:border-box; margin:0; padding:0; font-family: system-ui,-apple-system,Segoe UI,Roboto,Ubuntu; }
body{
    background: radial-gradient(1200px 600px at 15% 10%, rgba(50,240,230,.25), transparent 60%),
                radial-gradient(900px 500px at 85% 25%, rgba(10,163,255,.18), transparent 55%),
                var(--bg);
    color: var(--text);
}
a{ color: inherit; }


.layout{
    min-height:100vh;
    display:flex;
}


.sidebar{
    width: 260px;
    padding: 18px 16px;
    position: sticky;
    top: 0;
    height: 100vh;

    background: linear-gradient(160deg, rgba(10,163,255,.95), rgba(27,102,255,.92));
    color: #fff;

    box-shadow: 12px 0 40px rgba(16, 66, 140, .18);
}
.brand{
    display:flex;
    align-items:center;
    gap:10px;
    padding: 10px 10px 14px;
}
.brand-badge{
    width: 38px;
    height: 38px;
    border-radius: 14px;
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.22);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
    backdrop-filter: blur(8px);
}
.brand-title{
    font-weight: 900;
    letter-spacing: .3px;
    line-height: 1.05;
}
.brand-sub{
    font-size: 12px;
    opacity: .85;
    margin-top: 2px;
}

.nav{
    margin-top: 8px;
    padding: 8px;
    border-radius: var(--r);
    background: rgba(255,255,255,.10);
    border: 1px solid rgba(255,255,255,.14);
    backdrop-filter: blur(10px);
}

.navitem{
    display:flex;
    align-items:center;
    gap:10px;
    padding: 10px 12px;
    border-radius: 14px;
    text-decoration:none;
    color: rgba(255,255,255,.92);
    margin-bottom: 6px;
    transition: .15s ease;
}
.navitem:hover{
    background: rgba(255,255,255,.14);
    transform: translateY(-1px);
}
.navitem.active{
    background: rgba(255,255,255,.92);
    color: #08305a;
    box-shadow: 0 10px 25px rgba(0,0,0,.12);
}
.navicon{
    width: 28px;
    height: 28px;
    border-radius: 12px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: rgba(255,255,255,.14);
    border: 1px solid rgba(255,255,255,.18);
}
.navitem.active .navicon{
    background: rgba(10,163,255,.12);
    border-color: rgba(10,163,255,.18);
}


.main{
    flex:1;
    padding: 20px;
}


.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    margin-bottom: 14px;

    padding: 14px 16px;
    border-radius: var(--r);
    background: var(--card);
    border: 1px solid var(--line);
    box-shadow: var(--shadow2);
    backdrop-filter: blur(10px);
}
.heading{
    font-size: 22px;
    font-weight: 900;
    letter-spacing: .2px;
}
.subheading{
    font-size: 12px;
    color: var(--muted);
    margin-top: 2px;
}

.top-actions{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap: wrap;
}
.pill{
    padding: 8px 12px;
    border-radius: 999px;
    border: 1px solid var(--line);
    background: rgba(255,255,255,.55);
    color: rgba(11,27,42,.8);
    font-size: 12px;
}


.btnx{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    padding: 10px 14px;
    border-radius: 14px;
    border: none;
    cursor: pointer;
    text-decoration:none;
    color: white;

    background: linear-gradient(135deg, var(--blue1), var(--blue2));
    box-shadow: 0 12px 26px rgba(27,102,255,.22);
    transition: .15s ease;
}
.btnx:hover{ transform: translateY(-1px); opacity: .95; }
.btnx:active{ transform: translateY(0px); opacity: .9; }

.btn-soft{
    background: rgba(255,255,255,.70);
    color: #08305a;
    border: 1px solid var(--line);
    box-shadow: none;
}
.btn-soft:hover{ background: rgba(255,255,255,.85); }


.panel{
    background: var(--card2);
    border: 1px solid var(--line);
    border-radius: var(--r);
    padding: 16px;
    box-shadow: var(--shadow);
    backdrop-filter: blur(10px);
    margin-bottom: 14px;
}
.panel-title{
    font-size: 16px;
    font-weight: 900;
    margin-bottom: 12px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
}
.muted{ color: var(--muted); }


.input, select, textarea{
    width: 100%;
    padding: 11px 12px;
    border-radius: 14px;
    border: 1px solid var(--line);
    background: rgba(255,255,255,.85);
    outline:none;
}
.input:focus, select:focus, textarea:focus{
    border-color: rgba(10,163,255,.45);
    box-shadow: 0 0 0 4px rgba(10,163,255,.12);
}


table{ width:100%; border-collapse: collapse; overflow:hidden; }
th,td{
    text-align:left;
    padding: 11px 10px;
    border-bottom: 1px solid rgba(8, 40, 76, .06);
}
th{
    font-size: 12px;
    letter-spacing: .4px;
    text-transform: uppercase;
    color: rgba(11,27,42,.65);
    background: rgba(10,163,255,.06);
}
tr:hover td{ background: rgba(50,240,230,.06); }


.badge{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;

    background: rgba(50,240,230,.16);
    color: #046a63;
    border: 1px solid rgba(50,240,230,.20);
}
.badge-warn{
    background: rgba(255,165,0,.16);
    color: #b36a00;
    border: 1px solid rgba(255,165,0,.20);
}
.badge-danger{
    background: rgba(255,0,0,.10);
    color: #b80000;
    border: 1px solid rgba(255,0,0,.14);
}


.flash{
    border-radius: var(--r);
    padding: 12px 14px;
    margin-bottom: 12px;
    border: 1px solid rgba(50,240,230,.25);
    background: rgba(50,240,230,.16);
}

.link{
    color: rgba(27,102,255,.95);
    text-decoration:none;
    font-weight: 700;
}
.link:hover{ text-decoration: underline; }


@media (max-width: 900px){
    .sidebar{ width: 92px; padding: 14px 10px; }
    .brand-title, .brand-sub{ display:none; }
    .navitem span.label{ display:none; }
    .navitem{ justify-content:center; }
    .navicon{ width:34px; height:34px; }
}
@media (max-width: 520px){
    .main{ padding: 12px; }
    .topbar{ flex-direction: column; align-items:flex-start; }
}
</style>
</head>

<body>
<div class="layout">

    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-badge">📚</div>
            <div>
                <div class="brand-title">ONLINE<br/>LIBRARY</div>
                <div class="brand-sub">Creativity & Services</div>
            </div>
        </div>

        <nav class="nav">

            <a class="navitem {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <div class="navicon">🏠</div>
                <span class="label">Dashboard</span>
            </a>

            <a class="navitem {{ request()->is('books*') ? 'active' : '' }}" href="{{ route('books.index') }}">
                <div class="navicon">📚</div>
                <span class="label">Books</span>
            </a>

            <a class="navitem {{ request()->is('members*') ? 'active' : '' }}" href="{{ route('members.index') }}">
                <div class="navicon">👤</div>
                <span class="label">Members</span>
            </a>

            <a class="navitem {{ request()->is('loans') || request()->is('loans/*') ? 'active' : '' }}" href="{{ route('loans.index') }}">
                <div class="navicon">🔁</div>
                <span class="label">Loans</span>
            </a>

            <a class="navitem {{ request()->is('loans/overdue') ? 'active' : '' }}" href="{{ route('loans.overdue') }}">
                <div class="navicon">⏰</div>
                <span class="label">Overdue</span>
            </a>

            <a class="navitem {{ request()->is('reports') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <div class="navicon">📊</div>
                <span class="label">Reports</span>
            </a>

        </nav>

        <div style="height:12px;"></div>

        <div class="nav" style="padding:10px;">
            <div class="muted" style="color:rgba(255,255,255,.85); font-size:12px;">
                Logged in as:<br>
                <b style="color:#fff;">{{ Auth::user()->name ?? 'User' }}</b>
            </div>

            <div style="height:10px;"></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btnx btn-soft" style="width:100%;">
                    🚪 Logout
                </button>
            </form>
        </div>

    </aside>


    {{-- Main --}}
    <main class="main">

        <header class="topbar">
            <div>
                <div class="heading">@yield('heading','Dashboard')</div>
                <div class="subheading">ONLINE LIBRARY • Admin Panel</div>
            </div>

            <div class="top-actions">
                <div class="pill">📅 {{ now()->format('Y-m-d') }}</div>
                <a class="btnx btn-soft" href="{{ route('dashboard') }}">Home</a>
            </div>
        </header>

        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="flash" style="background: rgba(255,0,0,.08); border-color: rgba(255,0,0,.14); color:#8a0000;">
                <b>Fix these:</b>
                <ul style="margin-top:8px; padding-left:18px;">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</div>
</body>
</html>
