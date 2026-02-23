<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>@yield('title','Online Library')</title>

<style>
:root{
    --bg:#eef5fb;
    --text:#0b1b2a;
    --muted:rgba(11,27,42,.65);
    --line:rgba(8,40,76,.10);
    --blue1:#10b7ff;
    --blue2:#1262ff;
    --card:#ffffff;
    --shadow:0 22px 60px rgba(13,50,100,.12);
    --r:22px;
}
*{box-sizing:border-box;margin:0;padding:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu;}
body{
    min-height:100vh;
    background:
        radial-gradient(1200px 600px at 10% 10%, rgba(16,183,255,.18), transparent 60%),
        radial-gradient(1100px 560px at 90% 20%, rgba(18,98,255,.12), transparent 55%),
        var(--bg);
    color:var(--text);
}
a{color:inherit;text-decoration:none;}
.wrap{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:22px;
}
.shell{
    width:min(1200px,100%);
    background:var(--card);
    border:1px solid var(--line);
    box-shadow:var(--shadow);
    border-radius:var(--r);
    overflow:hidden;
    position:relative;
}


.top{
    position:absolute;
    top:16px; left:18px; right:18px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    z-index:5;
}
.brand{
    display:flex; gap:10px; align-items:center;
    font-weight:1000;
}
.logo{
    width:40px;height:40px;border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    background:rgba(255,255,255,.8);
    border:1px solid var(--line);
}
.menu{
    display:flex; gap:10px; align-items:center; flex-wrap:wrap;
}
.pill{
    padding:10px 14px;
    border-radius:999px;
    border:1px solid var(--line);
    background:rgba(255,255,255,.75);
    font-weight:900;
}
.pill.primary{
    border:none;
    color:#fff;
    background: linear-gradient(135deg, var(--blue1), var(--blue2));
    box-shadow: 0 14px 30px rgba(18,98,255,.18);
}


.stage{
    display:grid;
    grid-template-columns: 1.05fr 1fr;
    min-height: 640px;
}


.left{
    padding:84px 54px 46px;
    background:#fff;
}
.kicker{
    color:rgba(12,99,255,.9);
    font-weight:1000;
    letter-spacing:.3px;
}
.title{
    margin-top:10px;
    font-size:64px;
    font-weight:1100;
    line-height:1;
}
.sub{
    margin-top:12px;
    max-width:520px;
    color:var(--muted);
    font-size:14.5px;
}
.cta{
    margin-top:18px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}
.btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:11px 16px;
    border-radius:14px;
    border:1px solid var(--line);
    background:rgba(255,255,255,.9);
    font-weight:900;
    cursor:pointer;
}
.btn.primary{
    border:none;
    color:#fff;
    background: linear-gradient(135deg, var(--blue1), var(--blue2));
}


.right{
    position:relative;
    overflow:hidden;
    background: linear-gradient(135deg, rgba(16,183,255,.15), rgba(18,98,255,.08));
}
.diagonal{
    position:absolute;
    inset:0;
    background: linear-gradient(135deg, var(--blue1), var(--blue2));
    clip-path: polygon(35% 0, 100% 0, 100% 100%, 55% 100%);
}
.glow{
    position:absolute;
    inset:-40px;
    background:
        radial-gradient(520px 280px at 70% 20%, rgba(255,255,255,.25), transparent 60%),
        radial-gradient(620px 320px at 85% 55%, rgba(255,255,255,.18), transparent 60%);
    pointer-events:none;
}
.art{
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:80px 32px 32px;
    z-index:2;
}
.art img{
    width:100%;
    max-width:520px;
    max-height:460px;
    object-fit:contain;
    filter: drop-shadow(0 20px 45px rgba(0,0,0,.22));
    mix-blend-mode: screen; 
    opacity:.98;
}


.arrow{
    position:absolute;
    left:8px;
    top:50%;
    transform:translateY(-50%);
    width:34px;height:64px;
    border-radius:18px;
    background:rgba(16,183,255,.18);
    border:1px solid rgba(16,183,255,.25);
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:4;
}
.arrow:before{
    content:"‹";
    font-size:28px;
    font-weight:1000;
    color:rgba(18,98,255,.8);
}


.formbox{
    margin-top:18px;
    max-width: 460px;
    padding:18px;
    border-radius:18px;
    border:1px solid var(--line);
    background:rgba(255,255,255,.92);
}
.label{display:block;font-weight:900;font-size:12px;opacity:.7;margin:10px 0 6px;}
.input{
    width:100%;
    padding:11px 12px;
    border-radius:14px;
    border:1px solid var(--line);
    background:rgba(255,255,255,.95);
}
.input:focus{
    outline:none;
    border-color: rgba(16,183,255,.45);
    box-shadow:0 0 0 4px rgba(16,183,255,.12);
}
.err{margin-top:6px;color:#b80000;font-weight:900;font-size:12px;}
.smallrow{display:flex; justify-content:space-between; align-items:center; gap:10px; margin-top:10px; flex-wrap:wrap;}
.link{color:rgba(18,98,255,.95); font-weight:1000;}
.muted{color:var(--muted);}


@media(max-width: 980px){
    .stage{grid-template-columns:1fr;}
    .right{min-height:420px;}
    .left{padding:84px 22px 26px;}
    .title{font-size:46px;}
    .arrow{display:none;}
}
</style>
</head>

<body>
<div class="wrap">
    <div class="shell">
        <div class="arrow"></div>

        <div class="top">
            <a href="{{ route('home') }}" class="brand">
                <div class="logo">📚</div>
                <div>
                    <div>ONLINE LIBRARY</div>
                    <div style="font-size:12px; color:rgba(11,27,42,.65); font-weight:900;">Creativity &amp; Services</div>
                </div>
            </a>

            <div class="menu">
                <a class="pill" href="{{ route('home') }}">🏠 Home</a>

                @auth
                    <a class="pill primary" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="pill primary" href="{{ route('login') }}">Login</a>
                    <a class="pill" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>

        <div class="stage">
            <div class="left">
                @yield('left')
            </div>

            <div class="right">
                <div class="diagonal"></div>
                <div class="glow"></div>
                <div class="art">
                    <img src="{{ asset('images/hero.jpg') }}" alt="Library">
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>
