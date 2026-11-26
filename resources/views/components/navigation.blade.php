<aside class="sidebar">

    <div class="logo">
        Task Manager
    </div>

    <nav>

        @auth

            <a href="{{ route('tasks.index') }}"
                class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                Tasks
            </a>

            <a href="{{ route('tasks.create') }}"
                class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                Create Task
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link">
                    Logout
                </button>
            </form>

        @else

            <a href="{{ route('login') }}" class="nav-link">
                Login
            </a>

            <a href="{{ route('register') }}" class="nav-link">
                Register
            </a>

        @endauth

    </nav>

</aside>
