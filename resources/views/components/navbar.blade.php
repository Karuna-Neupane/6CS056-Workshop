<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>
    <div>
        @guest
            <a href="{{ route('register') }}"
               class="{{ request()->routeIs('register') ? 'active' : '' }}">Register</a>
            <a href="{{ route('login') }}"
               class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
               
            <form action="{{ route('logout') }}" method="POST" class="inline-form" 
               onsubmit="return confirm('Are you sure you want to log out?')">
                @csrf
                <button type="submit" class="btn">
                    Log Out ({{ auth()->user()->name }}) ({{ ucfirst(auth()->user()->role) }})
                </button>
            </form>
        @endauth
    </div>
</nav>