
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TodoFlow') | TodoFlow</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #20283e;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #17213a;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin: 0 10px 40px;
        }

        .brand span {
            color: #7c8cff;
        }

        .nav-label {
            color: #8792aa;
            font-size: 11px;
            margin: 25px 12px 12px;
            text-transform: uppercase;
        }

        .nav-link {
            display: block;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #c7cee0;
            text-decoration: none;
            border-radius: 9px;
        }

        .nav-link.active,
        .nav-link:hover {
            background: #34446a;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: white;
            padding: 20px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e8eaf0;
        }

        .topbar h3 {
            font-size: 20px;
        }

        .user-info {
            color: #65708a;
            font-size: 14px;
        }

        .content {
            padding: 32px;
            max-width: 1400px;
            margin: auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-size: 27px;
            margin-bottom: 7px;
        }

        .muted {
            color: #8992a6;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #5969e8;
            color: white;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn:hover {
            background: #4656d4;
        }

        .btn-danger {
            background: #fff0f0;
            color: #dc4444;
        }

        .btn-light {
            background: #edf0f7;
            color: #36415c;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card, .panel {
            background: white;
            padding: 23px;
            border-radius: 13px;
            border: 1px solid #eaedf3;
        }

        .stat-card p {
            color: #8992a6;
            font-size: 14px;
        }

        .stat-card h2 {
            font-size: 30px;
            margin-top: 12px;
        }

        .panel {
            padding: 24px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            color: #8992a6;
            font-size: 12px;
            text-transform: uppercase;
            padding: 15px 12px;
            background: #f8f9fc;
        }

        td {
            padding: 17px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fff5dc;
            color: #a87913;
        }

        .in_progress {
            background: #e9efff;
            color: #4565ce;
        }

        .completed {
            background: #e1f8ed;
            color: #218653;
        }

        .low {
            color: #218653;
        }

        .medium {
            color: #c18a20;
        }

        .high {
            color: #d64b4b;
        }

        .form-panel {
            max-width: 750px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 13px;
            border: 1px solid #dfe3ec;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .form-control:focus {
            border-color: #5969e8;
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .alert {
            padding: 14px 18px;
            background: #e1f8ed;
            color: #218653;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc4444;
            font-size: 13px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions form {
            display: inline;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #8992a6;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .content {
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .table-wrap {
                overflow-x: auto;
            }
        }

        @media(max-width: 550px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                margin: 10px;
            }

            .brand span {
                font-size: 22px;
            }

            .nav-label {
                display: none;
            }

            .nav-link {
                font-size: 0;
                text-align: center;
            }

            .nav-link:first-letter {
                font-size: 17px;
            }

            .topbar {
                padding: 17px;
            }

            .content {
                padding: 16px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<div class="app">

    <aside class="sidebar">
        <div class="brand">Todo<span>Flow.</span></div>

        <p class="nav-label">Workspace</p>

        <a href="{{ route('dashboard') }}"
        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            ▦ &nbsp; Dashboard
        </a>

        <a href="{{ route('todos.index') }}"
        class="nav-link {{ request()->routeIs('todos.*') ? 'active' : '' }}">
            ✓ &nbsp; My Todos
        </a>

        <a href="{{ route('todos.create') }}"
        class="nav-link {{ request()->routeIs('todos.create') ? 'active' : '' }}">
            ＋ &nbsp; Add Task
        </a>

        <p class="nav-label">Account</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-link"
                    style="width:100%;border:0;text-align:left;background:transparent;cursor:pointer">
                ↪ &nbsp; Logout
            </button>
        </form>
    </aside>
 
    <main class="main">

        <header class="topbar">
            <h3>@yield('header', 'My Workspace')</h3>

            <div class="user-info">
                {{ auth()->user()->name }}
            </div>
        </header>

        <section class="content">

            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert" style="background:#fff0f0;color:#dc4444">
                    Please correct the errors below.
                </div>
            @endif

            @yield('content')

        </section>
    </main>

</div>
</body>
</html>
