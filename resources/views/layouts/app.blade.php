<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LibraryCW') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
       
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, Helvetica, sans-serif; background: #eef3ff; color:#0b2b6b; }

        .page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card {
            width: min(1180px, 100%);
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 18px 50px rgba(10, 35, 90, 0.15);
            overflow: hidden;
            position: relative;
        }

        .nav { display:flex; align-items:center; justify-content:space-between; padding: 18px 26px; }
        .brand { display:flex; align-items:center; gap:10px; color:#0b2b6b; font-weight:800; text-decoration:none; }
        .brand .logo {
            width: 36px; height: 36px; border-radius: 12px;
            background: linear-gradient(135deg, #35d7ff, #0c63ff);
            display:grid; place-items:center; color:#fff; font-size: 18px;
            box-shadow: 0 8px 18px rgba(0, 140, 255, 0.25);
        }
        .menu { display:flex; gap: 18px; list-style:none; align-items:center; }
        .menu a { text-decoration:none; color:#0b2b6b; font-weight:700; font-size:13px; opacity:.9; }
        .menu a:hover { opacity: 1; text-decoration: underline; }

        
        .btnx {
            display:inline-flex; align-items:center; justify-content:center; gap:10px;
            padding: 12px 18px; border-radius: 999px;
            background: linear-gradient(135deg, #35d7ff, #0c63ff);
            color:#fff; text-decoration:none; font-weight:900; font-size:12px;
            box-shadow: 0 12px 24px rgba(0, 140, 255, 0.25);
            border:none; cursor:pointer;
        }
        .btnx:active { transform: translateY(1px); }

        
        .auth-wrap { display:grid; grid-template-columns: 1fr 1fr; min-height: 560px; position:relative; }
        .auth-wrap::after{
            content:""; position:absolute; top:0; right:0; width:46%; height:100%;
            background: linear-gradient(135deg, #1aa0ff, #0a56ff);
            clip-path: polygon(22% 0, 100% 0, 100% 100%, 0 100%);
            z-index:0;
        }
        .auth-left { padding: 70px 50px; z-index:2; }
        .kicker { color:#0ea5ff; font-weight:900; font-size:14px; margin-bottom:16px; }
        .title { font-size: 46px; line-height:1.05; letter-spacing:1px; font-weight:900; margin-bottom:12px; }
        .desc { color:#6b7aa6; font-size:13px; line-height:1.6; max-width: 440px; }

        .auth-right { z-index:2; display:flex; align-items:center; justify-content:center; padding:30px 20px; position:relative; }

       
        .form-card{
            width: min(420px, 95%);
            background: rgba(255,255,255,0.92);
            border-radius: 18px;
            box-shadow: 0 18px 40px rgba(0,0,0,0.12);
            padding: 22px;
        }
        .form-title { font-weight: 900; font-size: 18px; margin-bottom: 14px; }
        .field { margin-bottom: 12px; }
        .label { font-size: 12px; font-weight: 800; margin-bottom: 6px; display:block; color:#0b2b6b; }
        .input{
            width:100%; padding: 12px 12px; border-radius: 12px;
            border: 1px solid rgba(11,43,107,0.15);
            outline: none; background:#fff;
        }
        .input:focus{ border-color: rgba(12,99,255,0.55); box-shadow: 0 0 0 3px rgba(12,99,255,0.12); }
        .muted { font-size: 12px; color:#6b7aa6; }
        .row { display:flex; justify-content: space-between; align-items:center; gap: 12px; }
        .link { color:#0c63ff; font-weight:800; text-decoration:none; }
        .link:hover { text-decoration: underline; }
        .err { font-size: 12px; color:#d11; margin-top: 6px; }

    
        .dash {
            display:grid;
            grid-template-columns: 260px 1fr;
            min-height: 650px;
        }
        .sidebar {
            background: linear-gradient(180deg, #0a56ff, #1aa0ff);
            color:#fff;
            padding: 22px;
        }
        .side-brand { display:flex; align-items:center; gap:10px; font-weight:900; margin-bottom: 18px; }
        .side-brand .dot { width: 40px; height: 40px; border-radius: 14px; background: rgba(255,255,255,0.18); display:grid; place-items:center; }
        .navitem {
            display:flex; align-items:center; gap:10px;
            padding: 12px 12px; border-radius: 14px;
            color:#fff; text-decoration:none; font-weight:800; font-size: 13px;
            opacity: .95;
        }
        .navitem:hover { background: rgba(255,255,255,0.14); }
        .navitem.active { background: rgba(255,255,255,0.20); }
        .content {
            padding: 22px;
            background: linear-gradient(180deg, #ffffff, #f7fbff);
        }
        .topbar { display:flex; align-items:center; justify-content:space-between; gap: 12px; margin-bottom: 16px; }
        .hello { font-weight: 900; font-size: 18px; }
        .pill {
            padding: 10px 12px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid rgba(11,43,107,0.12);
            display:flex; align-items:center; gap:10px;
        }

        .grid4 { display:grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin: 14px 0 18px; }
        .stat {
            background:#fff; border-radius: 18px;
            border: 1px solid rgba(11,43,107,0.10);
            box-shadow: 0 12px 28px rgba(10,35,90,0.08);
            padding: 16px;
        }
        .stat .slabel { font-size: 12px; color:#6b7aa6; font-weight: 800; }
        .stat .svalue { font-size: 24px; font-weight: 900; margin-top: 8px; }

        .grid2 { display:grid; grid-template-columns: 1.2fr .8fr; gap: 14px; }
        .panel {
            background:#fff; border-radius: 18px;
            border: 1px solid rgba(11,43,107,0.10);
            box-shadow: 0 12px 28px rgba(10,35,90,0.08);
            padding: 16px;
        }
        .panel-title { font-weight: 900; margin-bottom: 12px; }

        table { width:100%; border-collapse: collapse; }
        th, td { text-align:left; padding: 10px 8px; font-size: 13px; }
        th { color:#6b7aa6; font-weight: 900; border-bottom: 1px solid rgba(11,43,107,0.10); }
        td { border-bottom: 1px solid rgba(11,43,107,0.06); }
        .badge { padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 900; background: rgba(12,99,255,0.12); color:#0c63ff; }

        @media (max-width: 980px){
            .auth-wrap{ grid-template-columns: 1fr; }
            .auth-wrap::after{ width:100%; height: 40%; clip-path: polygon(0 0, 100% 0, 100% 100%, 0 70%); }
            .dash{ grid-template-columns: 1fr; }
            .sidebar{ border-radius: 0; }
            .grid4{ grid-template-columns: repeat(2, 1fr); }
            .grid2{ grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    {{ $slot ?? '' }}
</body>
</html>
