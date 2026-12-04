<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'TechFix Pro - Soluciones profesionales para tu computadora')">
    <title>@yield('title', 'TechFix Pro') | Soporte Técnico</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        
        :root {
            --primary: #ED3547;
            --primary-light: #FF5363;
            --primary-dark: #D42538;
            --primary-soft: #FDECEE;
            --background: #F6F8FB;
            --background-secondary: #EEF2F7;
            --surface: #FFFFFF;
            --surface-light: #F1F4F8;
            --text: #1B2430;
            --text-secondary: #5B6676;
            --border: rgba(27, 36, 48, .12);
            --success: #2E7D5B;
            --warning: #C97A00;
            --danger: #ED3547;
            --radius: 16px;
            --shadow: 0 16px 38px rgba(27, 36, 48, .12);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(ellipse at 8% 0%, rgba(237, 53, 71, .07), transparent 34%),
                radial-gradient(ellipse at 100% 42%, rgba(255, 83, 99, .05), transparent 30%),
                var(--background);
            color: var(--text);
            line-height: 1.7;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        ::selection { background: #ED3547; color: #fff; }

        a { color: inherit; text-decoration: none; transition: color .18s ease, background .2s ease; }

        button, input, textarea, select { font: inherit; }
        button { cursor: pointer; }
        img, video, iframe { max-width: 100%; }

        .topbar {
            background: #fff;
            border-bottom: 2px solid var(--primary);
            padding: 8px max(4%, calc((100% - 1320px) / 2));
            font-size: 11px;
            min-height: 34px;
            color: var(--text-secondary);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .topbar strong { color: var(--primary); }

        .main-header {
            background: rgba(255, 255, 255, .92);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 8px 26px rgba(27, 36, 48, .06);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(15px);
        }
        .header-container {
            width: min(1320px, 92%);
            min-height: 86px;
            margin: auto;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 26px;
        }
        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -1px;
            white-space: nowrap;
            color: var(--text);
        }
        .logo-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            background: linear-gradient(145deg, #FF5363, #ED3547);
            border-radius: 15px;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 22px;
            box-shadow: 0 8px 22px rgba(237, 53, 71, .3), inset 0 1px 0 rgba(255, 255, 255, .3);
        }
        .logo span { color: var(--primary); }

        .main-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex-wrap: wrap;
        }
        .main-nav a {
            color: var(--text-secondary);
            font-size: 12px;
            font-weight: 600;
            padding: 10px 12px;
            border-radius: 9px;
            border: 1px solid transparent;
            white-space: nowrap;
        }
        .main-nav a:hover,
        .main-nav a.active {
            color: var(--primary-dark);
            background: var(--primary-soft);
            border-color: rgba(237, 53, 71, .25);
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-wrap: wrap;
        }
        .header-actions form { margin: 0; }
        .user-name { color: var(--text-secondary); font-size: 11px; white-space: nowrap; }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 19px;
            border-radius: 11px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 700;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease, border-color .18s ease;
            cursor: pointer;
            line-height: 1.4;
        }
        .btn-primary {
            background: linear-gradient(115deg, #FF5363 0%, #ED3547 72%);
            color: #fff;
            border-color: rgba(237, 53, 71, .6);
            box-shadow: 0 8px 20px rgba(237, 53, 71, .25), inset 0 1px 0 rgba(255, 255, 255, .25);
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(237, 53, 71, .35); }
        .btn-outline {
            background: #fff;
            border-color: rgba(27, 36, 48, .2);
            color: var(--text);
        }
        .btn-outline:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary-dark);
        }
        .btn-block { width: 100%; }

        main { flex: 1; width: 100%; min-width: 0; }

        .container,
        .home-container {
            width: min(1180px, 92%);
            max-width: 1180px;
            margin-left: auto;
            margin-right: auto;
        }
        .home-container { padding-top: 15px; }

        .page-header {
            padding: 65px 0;
            background:
                radial-gradient(ellipse at 88% 50%, rgba(237, 53, 71, .12), transparent 38%),
                linear-gradient(110deg, #FFFFFF, #F1F4F8);
            border-bottom: 1px solid var(--border);
        }
        .page-header h1 {
            font-size: clamp(32px, 4.5vw, 48px);
            line-height: 1.2;
            letter-spacing: -1.5px;
            font-weight: 800;
            margin-bottom: 10px;
            color: var(--text);
        }
        .page-header p { color: var(--text-secondary); max-width: 720px; }

        .breadcrumb { color: var(--text-secondary); font-size: 12px; margin-bottom: 14px; }
        .breadcrumb a { color: var(--primary-dark); }
        .breadcrumb a:hover { text-decoration: underline; }

        .content-section { padding: 65px 0; }

        .content-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 17px;
            box-shadow: 0 10px 28px rgba(27, 36, 48, .07);
            padding: clamp(22px, 4vw, 36px);
            margin-bottom: 25px;
            min-width: 0;
        }

        .section-description { color: var(--text-secondary); line-height: 1.75; margin-bottom: 24px; }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            margin-top: 30px;
        }
        .card {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 230px;
            min-width: 0;
            padding: 27px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 19px;
            box-shadow: 0 8px 22px rgba(27, 36, 48, .07);
            transition: transform .22s ease, border-color .22s ease, box-shadow .22s ease;
        }
        .card:before {
            content: "";
            position: absolute;
            left: 0; top: 0;
            width: 100%; height: 3px;
            background: linear-gradient(90deg, #ED3547, #FF5363, transparent 78%);
            opacity: 0;
            transition: opacity .25s;
        }
        .card:hover {
            transform: translateY(-6px);
            border-color: rgba(237, 53, 71, .5);
            box-shadow: 0 20px 42px rgba(27, 36, 48, .14), 0 0 24px rgba(237, 53, 71, .08);
        }
        .card:hover:before { opacity: 1; }
        .card h2, .card h3 {
            margin-bottom: 10px;
            color: var(--text);
            font-size: 18px;
            letter-spacing: -.3px;
        }
        .card p {
            flex: 1;
            margin-bottom: 12px;
            color: var(--text-secondary);
            font-size: 13px;
            line-height: 1.75;
        }
        .card > a { margin-top: 8px; color: var(--primary-dark); font-size: 13px; font-weight: 700; }
        .card > a:hover { color: var(--primary); text-decoration: underline; }

        .card-icon,
        .card-icon.blue, .card-icon.orange, .card-icon.green, .card-icon.purple, .card-icon.red {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            margin-bottom: 19px;
            border-radius: 15px;
            font-size: 23px;
            color: var(--primary);
            background: linear-gradient(145deg, rgba(255, 83, 99, .18), rgba(237, 53, 71, .07)) !important;
            border: 1px solid rgba(237, 53, 71, .2);
        }

        .form-group { margin-bottom: 18px; min-width: 0; }
        .form-group label {
            display: block;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
        }
        label { color: var(--text); }

        .form-group input,
        .form-group textarea,
        .form-group select,
        input[type="search"],
        input[type="email"],
        input[type="password"],
        input[type="text"],
        input[type="tel"],
        input[type="date"],
        input[type="time"] {
            width: 100%;
            min-width: 0;
            padding: 13px 15px;
            background: #fff;
            color: var(--text);
            border: 1px solid rgba(27, 36, 48, .2);
            border-radius: 11px;
            outline: none;
            transition: .2s ease;
        }
        input:focus, textarea:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(237, 53, 71, .14);
        }
        input::placeholder, textarea::placeholder { color: #98A2B3; }
        textarea { resize: vertical; min-height: 120px; }

        .error { display: block; color: var(--danger); font-size: 12px; margin-top: 6px; }

        .alert {
            padding: 14px 17px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
        }
        .alert-success { background: rgba(46, 125, 91, .08);  border-color: rgba(46, 125, 91, .3);  color: #1F6446; }
        .alert-danger  { background: rgba(237, 53, 71, .08);  border-color: rgba(237, 53, 71, .35); color: #B3202F; }
        .alert-warning { background: rgba(201, 122, 0, .08);  border-color: rgba(201, 122, 0, .3);  color: #8A5400; }
        .alert-info    { background: rgba(27, 36, 48, .04);   border-color: rgba(27, 36, 48, .15);  color: var(--text); }
        .alert ul { padding-left: 20px; }

        .alert-box {
            padding: 17px;
            border-left: 4px solid var(--primary);
            background: var(--primary-soft);
            border-radius: 12px;
            margin: 20px 0;
            color: var(--text);
        }

        .steps { display: grid; gap: 15px; padding-left: 0; list-style: none; }
        .steps li, .step {
            background: var(--surface);
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 8px 20px rgba(27, 36, 48, .06);
        }
        .step h3 { margin-bottom: 8px; }
        .step p { color: var(--text-secondary); }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            margin: 18px 0;
            border: 1px solid var(--border);
            border-radius: 14px;
        }
        table { width: 100%; border-collapse: collapse; background: var(--surface); min-width: 480px; }
        th, td {
            border-bottom: 1px solid var(--border);
            padding: 12px 14px;
            text-align: left;
            vertical-align: top;
        }
        th { background: var(--surface-light); color: var(--primary-dark); font-size: 13px; }
        td { color: var(--text-secondary); font-size: 13px; }
        tr:hover td { background: rgba(237, 53, 71, .04); }
        tr:last-child td { border-bottom: none; }

        .content-box h2, .content-box h3, .content-box h4,
        .content-box h5, .content-box h6 {
            color: var(--text);
            margin-top: 22px;
            margin-bottom: 10px;
        }
        .content-box h2:first-child, .content-box h3:first-child { margin-top: 0; }
        .content-box p, .content-box li, .content-box dd { color: var(--text-secondary); }
        .content-box ul, .content-box ol { padding-left: 23px; margin: 12px 0; }
        .content-box li { margin-bottom: 7px; }
        .content-box a { color: var(--primary-dark); }
        .content-box a:hover { text-decoration: underline; }
        .content-box hr { border: 0; border-top: 1px solid var(--border); margin: 25px 0; }
        .content-box blockquote {
            padding: 16px 20px;
            border-left: 4px solid var(--primary);
            background: var(--surface-light);
            border-radius: 8px;
            margin: 20px 0;
        }
        .content-box code, .content-box kbd, .content-box samp {
            background: var(--primary-soft);
            color: var(--primary-dark);
            padding: 3px 6px;
            border-radius: 5px;
        }
        .content-box pre {
            overflow-x: auto;
            background: #1B2430;
            color: #EDF1F5;
            padding: 16px;
            border-radius: 10px;
            margin: 15px 0;
        }
        .content-box pre code { padding: 0; background: transparent; color: inherit; }
        .content-box figure { max-width: 100%; }
        .content-box figcaption { color: var(--text-secondary); }
        .content-box details {
            background: var(--surface-light);
            border: 1px solid var(--border);
            border-radius: 10px;
            margin: 12px 0;
        }
        .content-box summary { padding: 13px 16px; cursor: pointer; font-weight: 700; }
        .content-box details p { padding: 0 16px 15px; }

        video, iframe { border-radius: 12px; }
        .media-container { width: 100%; overflow: hidden; border-radius: var(--radius); }

        .main-footer {
            margin-top: 75px;
            background: #fff;
            border-top: 3px solid var(--primary);
        }
        .footer-container {
            width: min(1150px, 90%);
            margin: auto;
            padding: 55px 0 35px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 36px;
        }
        .footer-column h3 { font-size: 15px; margin-bottom: 14px; color: var(--text); }
        .footer-column p, .footer-column a { color: var(--text-secondary); font-size: 12px; }
        .footer-column a { display: block; margin-bottom: 9px; }
        .footer-column a.logo { color: var(--text); font-size: 22px; }
        .footer-column a:hover { color: var(--primary); }
        .footer-bottom {
            border-top: 1px solid var(--border);
            background: var(--background-secondary);
            text-align: center;
            padding: 17px;
            color: var(--text-secondary);
            font-size: 11px;
        }

        .text-primary { color: var(--primary); }
        .text-muted { color: var(--text-secondary); }
        .text-center { text-align: center; }
        .mt-20 { margin-top: 20px; }
        .mb-20 { margin-bottom: 20px; }

        .hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100%;
            padding: clamp(76px, 10vw, 132px) 0 100px;
            border-bottom: 1px solid var(--border);
            background:
                radial-gradient(ellipse at 82% 36%, rgba(237, 53, 71, .16), transparent 34%),
                radial-gradient(ellipse at 100% 100%, rgba(255, 83, 99, .08), transparent 42%),
                linear-gradient(120deg, #FFFFFF 0%, #F6F8FB 58%, #FDEFF1 100%);
        }
        .hero:before {
            content: "";
            position: absolute;
            z-index: -1;
            width: 440px; height: 440px;
            right: 4%; top: 8%;
            border: 1px solid rgba(237, 53, 71, .2);
            border-radius: 50%;
            box-shadow: 0 0 0 42px rgba(237, 53, 71, .035), 0 0 0 86px rgba(237, 53, 71, .022);
            pointer-events: none;
        }
        .hero-inner { position: relative; z-index: 1; width: min(1180px, 92%); max-width: 1180px; margin: 0 auto; }
        .hero-badge {
            display: inline-block;
            padding: 9px 15px;
            margin-bottom: 18px;
            color: var(--primary-dark);
            background: var(--primary-soft);
            border: 1px solid rgba(237, 53, 71, .35);
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.1px;
        }
        .hero h1 {
            max-width: 900px;
            margin-bottom: 18px;
            color: var(--text);
            font-size: clamp(42px, 6.5vw, 76px);
            line-height: 1.04;
            letter-spacing: -3px;
            font-weight: 800;
            text-wrap: balance;
        }
        .hero h1 strong, .hero h1 span { color: var(--primary); }
        .hero-inner > p {
            max-width: 680px;
            margin-bottom: 25px;
            color: var(--text-secondary);
            font-size: clamp(15px, 1.5vw, 18px);
            line-height: 1.8;
        }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 30px; margin-bottom: 25px; }
        .hero-information {
            max-width: 750px;
            padding: 12px 0 12px 18px;
            border-left: 3px solid var(--primary);
        }
        .hero-information p { color: var(--text-secondary); font-size: 13px; }

        .section { padding: 72px 0; border-bottom: 1px solid var(--border); }
        .section-title {
            margin-bottom: 8px;
            color: var(--text);
            font-size: clamp(25px, 3vw, 36px);
            font-weight: 800;
            letter-spacing: -1.1px;
        }
        .section-subtitle {
            max-width: 760px;
            margin-bottom: 20px;
            color: var(--text-secondary);
            font-size: 14px;
            line-height: 1.8;
        }
        .section > p { max-width: 850px; margin-bottom: 22px; color: var(--text-secondary); }

        .badge,
        .badge-blue, .badge-green, .badge-orange {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            color: var(--primary-dark);
            background: var(--primary-soft);
            border: 1px solid rgba(237, 53, 71, .22);
        }
        .badge-red { background: var(--primary-soft); color: var(--primary-dark); border: 1px solid rgba(237, 53, 71, .25); }

        progress { width: 100%; height: 9px; accent-color: var(--primary); }

        .section aside {
            margin-top: 22px;
            padding: 20px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: 12px;
        }
        .section aside h3, .section article h3 { margin-bottom: 8px; color: var(--text); }
        .section aside p, .section article p { color: var(--text-secondary); font-size: 14px; }
        .section article {
            margin-top: 18px;
            padding: 18px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
        }
        .section ul { padding-left: 25px; color: var(--text-secondary); }
        .section li { margin-bottom: 8px; }
        .section .alert { display: flex; align-items: flex-start; gap: 12px; line-height: 1.6; }
        .alert-icon { font-size: 22px; }
        .section footer {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
            color: var(--text-secondary);
        }

        a:focus-visible, button:focus-visible, input:focus-visible,
        textarea:focus-visible, select:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 3px;
        }

        @media (max-width: 1100px) {
            .header-container { grid-template-columns: 1fr auto; gap: 10px 18px; padding: 12px 0; }
            .main-nav { grid-column: 1 / -1; grid-row: 2; justify-content: center; padding-bottom: 5px; }
            .header-actions { grid-column: 2; grid-row: 1; }
        }
        @media (max-width: 900px) {
            .main-nav { justify-content: flex-start; overflow-x: auto; flex-wrap: nowrap; padding: 4px 0 8px; }
        }
        @media (max-width: 850px) {
            .card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 650px) {
            .topbar { justify-content: center; text-align: center; }
            .header-container { grid-template-columns: 1fr; justify-items: center; gap: 12px; width: 92%; }
            .logo { font-size: 19px; }
            .main-nav { grid-column: 1; grid-row: auto; width: 100%; justify-content: center; gap: 3px; }
            .main-nav a { font-size: 11px; padding: 6px 8px; }
            .header-actions { grid-column: 1; grid-row: auto; justify-content: center; }
            .page-header { padding: 35px 0; }
            .content-section { padding: 30px 0; }
            .content-box { padding: 19px; }
            .footer-container { grid-template-columns: 1fr; gap: 25px; }
            .btn { padding: 10px 14px; }
            .hero { padding: 68px 0 70px; }
            .hero:before { width: 250px; height: 250px; right: -100px; top: 5%; }
            .hero h1 { letter-spacing: -1.8px; }
            .section { padding: 52px 0; }
            .card { padding: 20px; }
        }
        @media (max-width: 550px) {
            .card-grid { grid-template-columns: 1fr; }
            .hero-actions { flex-direction: column; align-items: stretch; }
            .hero-actions .btn { width: 100%; }
        }
        @media (max-width: 380px) {
            .main-nav a { font-size: 10px; padding: 5px 6px; }
            .user-name { white-space: normal; text-align: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            * { transition: none !important; }
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="topbar">
        <div>
            <strong>TECHFIX PRO</strong> | Soluciones y soporte técnico
        </div>
        <div>
            Atención y mantenimiento de equipos de cómputo
        </div>
    </div>

    <header class="main-header">
        <div class="header-container">

            <a href="/inicio" class="logo">
                <div class="logo-icon">T</div>
                <div>TECHFIX <span>PRO</span></div>
            </a>

            <nav class="main-nav">
                @if(session()->has('usuario'))
                    <a href="/inicio">Inicio</a>
                    <a href="/acerca">Acerca de</a>
                    <a href="/instalar-windows">Windows</a>
                    <a href="/mantenimiento">Mantenimiento</a>
                    <a href="/diagnostico">Diagnóstico</a>
                    <a href="/herramientas">Herramientas</a>
                    <a href="/buscar">Buscar</a>
                    <a href="/contacto">Contacto</a>
                @else
                    <a href="/login">Iniciar sesión</a>
                    <a href="/registro">Crear cuenta</a>
                @endif
            </nav>

            
<div class="header-actions">

    @if(session()->has('usuario'))

        <span class="user-name">
            Hola, {{ session('usuario.nombre') }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-outline">
                Cerrar sesión
            </button>
        </form>

    @else

        <a href="/login" class="btn btn-outline">
            Entrar
        </a>

        <a href="/registro" class="btn btn-primary">
            Registrarse
        </a>

    @endif

</div>


        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="container mt-20">
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="main-footer">
        <div class="footer-container">

            <div class="footer-column">
                <a href="/inicio" class="logo mb-20">
                    <div class="logo-icon">T</div>
                    <div>TECHFIX <span>PRO</span></div>
                </a>

                <p>
                    Plataforma de soporte técnico dedicada a proporcionar
                    información, guías y soluciones para el mantenimiento
                    y reparación de computadoras.
                </p>
            </div>

            <div class="footer-column">
                <h3>Explorar</h3>
                <a href="/inicio">Inicio</a>
                <a href="/acerca">Acerca de</a>
                <a href="/blog">Blog</a>
                <a href="/faq">Preguntas frecuentes</a>
                <a href="/videos">Videos</a>
                <a href="/buscar">Buscar guías</a>
                <a href="/historial-busquedas">Historial</a>
                <a href="{{ route('admin.mensajes') }}">Buscar contacto</a>
                <a href="{{ route('admin.actividad') }}">Buscar registros</a>
            </div>

            <div class="footer-column">
                <h3>Soporte técnico</h3>
                <a href="/diagnostico">Diagnóstico</a>
                <a href="/mantenimiento">Mantenimiento</a>
                <a href="/instalar-windows">Instalar Windows</a>
                <a href="/herramientas">Herramientas</a>
                <a href="/contacto">Contacto</a>
            </div>

        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} TechFix Pro. Todos los derechos reservados.
            <br>
            Proyecto académico de soporte técnico.
        </div>
    </footer>

    @stack('scripts')

</body>
</html>
