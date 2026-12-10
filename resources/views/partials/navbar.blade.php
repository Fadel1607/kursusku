<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            KursusKu
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.*') ? 'active fw-semibold' : '' }}" href="{{ route('courses.index') }}">Kursus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('participants.*') ? 'active fw-semibold' : '' }}" href="{{ route('participants.index') }}">Participant</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('enrollments.create') ? 'active fw-semibold' : '' }}" href="{{ route('enrollments.create') }}">Pendaftaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('enrollments.index') ? 'active fw-semibold' : '' }}" href="{{ route('enrollments.index') }}">Laporan</a>
                    </li>

                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('staff.*') ? 'active fw-semibold' : '' }}" href="{{ route('staff.index') }}">Akun Staff</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active fw-semibold' : '' }}" href="{{ route('audit-logs.index') }}">Audit Log</a>
                        </li>
                    @endif

                    <li class="nav-item ms-lg-3 d-flex align-items-center gap-2">
                        <a class="navbar-text text-white-50 text-decoration-none" href="{{ route('profile.edit') }}" title="Profil Saya">
                            {{ auth()->user()->name }}
                            <small>({{ auth()->user()->role }})</small>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('registration.form') }}">Daftar Kursus</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>