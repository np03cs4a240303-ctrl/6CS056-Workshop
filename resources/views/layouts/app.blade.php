<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6fb; min-height: 100vh; }

        /* Navbar */
        .app-navbar { background: linear-gradient(90deg, #4f46e5, #7c3aed); }
        .app-navbar .navbar-brand { font-weight: 700; letter-spacing: .3px; }
        .app-navbar .nav-link { color: rgba(255,255,255,.8); padding: .5rem 1rem; border-radius: 8px; }
        .app-navbar .nav-link:hover { color: #fff; background: rgba(255,255,255,.12); }
        .app-navbar .nav-link.active { color: #fff; background: rgba(255,255,255,.22); }

        /* Cards (lists + detail pages) */
        .page-card { background: #fff; border: 0; border-radius: 14px; box-shadow: 0 2px 14px rgba(0,0,0,.06); padding: 1.25rem; }

        /* Form card (create / edit) */
        .form-card { max-width: 720px; margin: 0 auto; background: #fff; border: 0; border-radius: 14px;
                     box-shadow: 0 2px 14px rgba(0,0,0,.08); padding: 1.75rem; }
        .form-label { font-weight: 600; }
        .form-control, .form-select { border-radius: 8px; }
        .form-control:focus, .form-select:focus { border-color: #7c3aed; box-shadow: 0 0 0 .2rem rgba(124,58,237,.15); }

        /* Buttons */
        .btn { border-radius: 8px; }
        .btn-primary { background: #4f46e5; border-color: #4f46e5; }
        .btn-primary:hover { background: #4338ca; border-color: #4338ca; }

        /* Tables */
        .table thead th { background: #f1f3f9; border-bottom: 0; font-size: .85rem; text-transform: uppercase; letter-spacing: .4px; color: #555; }
        .table-hover tbody tr:hover { background: #f8f9ff; }

        /* Alerts */
        .alert { border: 0; border-radius: 10px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand navbar-dark app-navbar mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Training Institute</a>

        <div class="navbar-nav ms-auto">

            @auth
                <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
                   href="{{ route('students.index') }}">Students</a>

                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                   href="{{ route('courses.index') }}">Courses</a>

                <span class="nav-link text-white">
                    Welcome, {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm mt-1">
                        Logout
                    </button>
                </form>

            @else
                <a class="nav-link" href="{{ route('login') }}">Login</a>
                <a class="nav-link" href="{{ url('/register') }}">Register</a>
            @endauth

        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <strong>Please fix these:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
