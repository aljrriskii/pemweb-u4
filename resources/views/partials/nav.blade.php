<nav class="site-nav" aria-label="Main Navigation">
    <div class="site-nav-left">
        <a href="{{ route('home') }}" class="nav-brand">Warta Kampus</a>
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>

        @auth
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">Artikel</a>
        @endauth
    </div>

    <div class="site-nav-right">
        @auth
            <span class="nav-user">Hi, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="nav-btn-logout">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
            <a href="{{ route('register') }}" class="nav-btn-primary">Register</a>
        @endguest
    </div>
</nav>
