<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f8;
            color: #1f2933;
            line-height: 1.5;
        }
        header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.9rem 1.5rem;
            background: #1f2933;
            color: #fff;
        }
        header .brand {
            font-size: 1.05rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }
        header nav a {
            color: #cbd2d9;
            text-decoration: none;
            padding: 0.35rem 0.65rem;
            margin-left: 0.25rem;
            border-radius: 0.375rem;
        }
        header nav a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }
        main {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1.25rem 3rem;
        }
        h1, h2 { margin-top: 0; }
        .alert {
            background: #e3f9e5;
            color: #0b6b2f;
            border: 1px solid #b7ebc2;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.25rem;
        }
        a { color: #2563eb; }
        table {
            width: 100%;
            border: none;
            border-collapse: collapse;
            background: #fff;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        th, td {
            padding: 0.7rem 0.9rem;
            text-align: left;
            border-bottom: 1px solid #e4e7eb;
        }
        th {
            background: #f0f4f8;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #52606d;
        }
        tr:last-child td { border-bottom: none; }
        input, select, textarea {
            width: 100%;
            max-width: 420px;
            padding: 0.5rem 0.6rem;
            border: 1px solid #cbd2d9;
            border-radius: 0.375rem;
            font: inherit;
        }
        button {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font: inherit;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <header>
        <span class="brand">Training Institute</span>
        <nav>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>
        </nav>
    </header>

    <main>
        @if(session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
