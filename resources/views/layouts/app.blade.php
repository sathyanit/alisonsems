<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Employee Management') · {{ config('app.name') }}</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #202b25;
            --muted: #78827b;
            --line: #e6e9e2;
            --paper: #fff;
            --canvas: #f5f6f1;
            --green: #355b46;
            --green-dark: #294a38;
            --green-pale: #eaf0e9;
            --amber: #d3a75d;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            color: var(--ink);
            background: var(--canvas);
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        button, .button { transition: background .16s ease, border-color .16s ease, transform .16s ease; }
        .app-shell { min-height: 100vh; }
        .sidebar {
            position: fixed; inset: 0 auto 0 0; z-index: 3; display: flex; width: 248px;
            flex-direction: column; padding: 27px 18px 20px; color: #f4f4ed; background: var(--green-dark);
        }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 10px 34px; }
        .brand-mark {
            display: grid; width: 38px; height: 38px; place-items: center; border: 1px solid #79917f;
            border-radius: 12px; color: #f3d9a7; font: 700 17px Georgia, serif;
        }
        .brand-name { font: 600 18px Georgia, "Times New Roman", serif; letter-spacing: -.3px; }
        .brand-caption { display: block; margin-top: 3px; color: #bdc9be; font: 10px "Segoe UI", sans-serif; letter-spacing: 1.5px; text-transform: uppercase; }
        .nav-label { padding: 0 12px; margin: 2px 0 10px; color: #a9b8ac; font-size: 10px; font-weight: 700; letter-spacing: 1.6px; text-transform: uppercase; }
        .side-link { display: flex; align-items: center; gap: 12px; min-height: 44px; margin: 3px 0; padding: 0 12px; border-radius: 7px; color: #e0e7e0; font-size: 13px; }
        .side-link:hover, .side-link.active { background: #45634f; color: white; text-decoration: none; }
        .side-icon { display: inline-grid; width: 20px; place-items: center; color: #d8c392; font-size: 17px; }
        .side-note { margin-top: auto; padding: 16px 13px; border-top: 1px solid #49634f; color: #c3cec4; font-size: 11px; line-height: 1.6; }
        .side-note strong { display: block; margin-bottom: 4px; color: #f4f4ed; font: 15px Georgia, serif; }
        .work-area { min-height: 100vh; margin-left: 248px; }
        .topbar { display: flex; height: 76px; align-items: center; justify-content: space-between; padding: 0 42px; border-bottom: 1px solid var(--line); background: rgba(255,255,255,.82); }
        .crumb { color: var(--muted); font-size: 12px; }
        .crumb strong { color: var(--ink); font-weight: 600; }
        .top-actions { display: flex; align-items: center; gap: 14px; }
        .admin-label { color: var(--muted); font-size: 12px; }
        .admin-mark { display: grid; width: 34px; height: 34px; place-items: center; border-radius: 50%; background: #e8eee7; color: var(--green); font: 600 13px Georgia, serif; }
        .topbar form { margin: 0; }
        main { max-width: 1280px; margin: 0 auto; padding: 36px 42px 64px; }
        .auth-shell { min-height: 100vh; background: radial-gradient(ellipse at 82% 18%, #e8ede2 0, transparent 30%), var(--canvas); }
        .auth-head { display: flex; align-items: center; padding: 28px max(24px, calc((100% - 1100px) / 2)); }
        .auth-head .brand { padding: 0; color: var(--green-dark); }
        .auth-head .brand-mark { border-color: #b7c5b7; color: var(--green); }
        .auth-main { display: grid; min-height: calc(100vh - 94px); place-items: center; padding: 28px 20px 70px; }
        .auth-card { width: min(100%, 440px); padding: 38px 40px; border: 1px solid #e8e9df; border-radius: 13px; background: #fff; box-shadow: 0 18px 55px rgba(40,54,41,.08); }
        .auth-card h1 { margin: 8px 0; font: 500 32px Georgia, "Times New Roman", serif; letter-spacing: -.6px; }
        .auth-card .auth-intro { margin: 0 0 25px; color: var(--muted); font-size: 13px; line-height: 1.6; }
        .eyebrow { margin: 0 0 9px; color: #8d7447; font-size: 10px; font-weight: 700; letter-spacing: 1.8px; text-transform: uppercase; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: 8px; font: 500 30px Georgia, "Times New Roman", serif; letter-spacing: -.55px; }
        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 18px; margin-bottom: 26px; }
        .page-heading p:not(.eyebrow) { margin: 0; color: var(--muted); font-size: 13px; }
        .card { margin: 16px 0; padding: 22px; border: 1px solid var(--line); border-radius: 9px; background: var(--paper); }
        .toolbar, .actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .toolbar { justify-content: space-between; }
        .actions form { display: inline; margin: 0; }
        .button, button {
            display: inline-flex; min-height: 39px; align-items: center; justify-content: center; gap: 8px;
            padding: 0 15px; border: 1px solid var(--green); border-radius: 6px; background: var(--green);
            color: white; cursor: pointer; font-size: 12px; font-weight: 600;
        }
        .button:hover, button:hover { transform: translateY(-1px); border-color: var(--green-dark); background: var(--green-dark); text-decoration: none; }
        .button.secondary { border-color: var(--line); background: white; color: #57635a; }
        .button.secondary:hover { border-color: #c7d0c5; background: #f8faf7; }
        .button.danger, button.danger { min-height: 31px; padding: 0 10px; border-color: transparent; background: #fbefed; color: #a34739; }
        .button.danger:hover, button.danger:hover { background: #f5dfdb; }
        input, select, textarea {
            width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #dfe3db;
            border-radius: 6px; outline: none; background: white; color: var(--ink); font-size: 13px;
        }
        input:focus, select:focus, textarea:focus { border-color: #77937d; box-shadow: 0 0 0 3px rgba(83,122,93,.12); }
        input::placeholder { color: #a1a9a0; }
        input[type="checkbox"] { width: auto; min-height: auto; accent-color: var(--green); }
        input[type="file"] { padding: 8px; }
        label { display: block; margin: 0 0 7px; color: #566158; font-size: 11px; font-weight: 700; letter-spacing: .2px; }
        .form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
        .form-row > div { min-width: 0; }
        .form-row label { margin-top: 5px; }
        textarea { resize: vertical; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 12px; border-bottom: 1px solid #edf0ea; text-align: left; vertical-align: middle; white-space: nowrap; }
        th { background: #fafbf8; color: #808981; font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
        td { color: #59635b; font-size: 12px; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fcfdfb; }
        .employee-cell { display: flex; min-width: 180px; align-items: center; gap: 11px; }
        .avatar { display: grid; width: 36px; height: 36px; flex: 0 0 36px; place-items: center; border-radius: 50%; background: var(--green-pale); color: var(--green); font: 600 13px Georgia, serif; }
        .employee-name { color: var(--ink); font-weight: 600; }
        .employee-email { display: block; margin-top: 3px; color: #98a098; font-size: 10px; }
        .department-tag { display: inline-block; padding: 5px 8px; border-radius: 4px; background: #f1f3ed; color: #59665a; font-size: 10px; }
        .action-link { color: var(--green); font-size: 11px; font-weight: 700; }
        .muted { color: var(--muted); }
        .alert { margin: 14px 0 20px; padding: 12px 15px; border: 1px solid #dce8da; border-radius: 6px; background: #edf4eb; color: #355b3a; font-size: 13px; }
        .alert.error { border-color: #f1d8d1; background: #fcf0ed; color: #912d23; }
        .errors { margin-top: 5px; color: #b42332; font-size: 11px; }
        .muted-help { margin: 8px 0 0; color: #8a938a; font-size: 11px; }
        .photo { width: 96px; height: 96px; object-fit: cover; border-radius: 10px; }
        .profile-card { display: grid; grid-template-columns: 140px minmax(0, 1fr); gap: 28px; }
        .profile-photo { width: 128px; height: 128px; object-fit: cover; border-radius: 12px; background: var(--green-pale); }
        .profile-placeholder { display: grid; width: 128px; height: 128px; place-items: center; border-radius: 12px; background: var(--green-pale); color: var(--green); font: 38px Georgia, serif; }
        .profile-details { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 24px; margin: 0; }
        .profile-details div { padding-bottom: 12px; border-bottom: 1px solid #edf0ea; }
        .profile-details dt { margin-bottom: 6px; color: #8a938a; font-size: 10px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase; }
        .profile-details dd { margin: 0; color: var(--ink); font-size: 13px; line-height: 1.5; }
        .pagination nav { display: flex; justify-content: flex-end; }
        .pagination nav > div:first-child { display: none; }
        .pagination nav > div:last-child > span, .pagination nav > div:last-child > a,
        .pagination nav a, .pagination nav span { padding: 7px 10px; border: 1px solid var(--line); background: white; color: var(--green); font-size: 11px; }
        .pagination nav span[aria-current="page"] span { background: var(--green); color: white; }
        .pagination svg { width: 14px; height: 14px; vertical-align: middle; }
        @media (max-width: 820px) {
            .sidebar { position: static; width: auto; padding: 14px 18px; }
            .brand { padding: 0 4px 12px; }
            .sidebar .nav-label, .sidebar .side-note { display: none; }
            .sidebar nav { display: flex; gap: 6px; }
            .side-link { min-height: 36px; margin: 0; padding: 0 10px; }
            .side-icon { display: none; }
            .work-area { margin-left: 0; }
            .topbar { height: 56px; padding: 0 20px; }
            main { padding: 26px 20px 48px; }
        }
        @media (max-width: 560px) {
            .topbar { padding: 0 15px; }
            main { padding: 22px 14px 36px; }
            .page-heading { align-items: flex-start; flex-direction: column; }
            .page-heading h1 { font-size: 27px; }
            .form-row, .profile-details { grid-template-columns: 1fr; gap: 14px; }
            .profile-card { grid-template-columns: 1fr; gap: 18px; }
            .auth-card { padding: 29px 23px; }
            .sidebar { padding: 12px 14px; }
            .brand-name { font-size: 16px; }
        }
    </style>
</head>
<body class="@auth app-shell @else auth-shell @endauth">
@auth
    <aside class="sidebar">
        <a class="brand" href="{{ route('employees.index') }}">
            <span class="brand-mark">E.</span>
            <span><span class="brand-name">Fieldnotes</span><span class="brand-caption">People &amp; work</span></span>
        </a>
        <p class="nav-label">Workspace</p>
        <nav aria-label="Main navigation">
            <a class="side-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                <span class="side-icon">◫</span> Employees
            </a>
            <a class="side-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" href="{{ route('departments.index') }}">
                <span class="side-icon">⌂</span> Departments
            </a>
        </nav>
        <div class="side-note"><strong>A little more human.</strong>Keep your team records organized, clear, and up to date.</div>
    </aside>
    <div class="work-area">
        <header class="topbar">
            <div class="crumb">Workspace <span aria-hidden="true">/</span> <strong>@yield('title', 'Employees')</strong></div>
            <div class="top-actions">
                <span class="admin-label">{{ auth()->user()->name }}</span>
                <span class="admin-mark">{{ str(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button secondary" type="submit">Log out</button>
                </form>
            </div>
        </header>
        <main>
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
@else
    <header class="auth-head">
        <a class="brand" href="{{ route('login') }}">
            <span class="brand-mark">E.</span>
            <span><span class="brand-name">Fieldnotes</span><span class="brand-caption">People &amp; work</span></span>
        </a>
    </header>
    <main class="auth-main">
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
@endauth
</body>
</html>
