<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fellows Portal') - AU Media Fellowship</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    @stack('styles')
</head>
<body class="portal-body">
    @php $portalUser = auth()->user(); @endphp
    <div class="portal-layout">
        <aside class="portal-sidebar">
            <div class="portal-brand">
                <img src="{{ asset('images/flagships/au.png') }}" alt="African Union logo">
                <div>
                    <strong>AU Media Fellowship</strong>
                    <span>Fellows Workspace</span>
                </div>
            </div>

            <div class="portal-user-card">
                <strong>{{ $portalUser?->name }}</strong>
                <span>{{ $portalUser?->email }}</span>
            </div>

            <nav class="portal-nav">
                <a href="{{ route('portal.dashboard') }}" class="{{ request()->routeIs('portal.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
                <a href="{{ route('portal.profile') }}" class="{{ request()->routeIs('portal.profile') ? 'active' : '' }}"><i class="fa-solid fa-id-card"></i> Profile</a>
                <a href="{{ route('portal.reports') }}" class="{{ request()->routeIs('portal.reports') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i> Monthly Reports</a>
                <a href="{{ route('portal.projects') }}" class="{{ request()->routeIs('portal.projects') ? 'active' : '' }}"><i class="fa-solid fa-photo-film"></i> Projects</a>
                <a href="{{ route('portal.work-plans') }}" class="{{ request()->routeIs('portal.work-plans') ? 'active' : '' }}"><i class="fa-solid fa-list-check"></i> Work Plans</a>
                <a href="{{ route('portal.calendar') }}" class="{{ request()->routeIs('portal.calendar') ? 'active' : '' }}"><i class="fa-solid fa-calendar-days"></i> Calendar</a>
                <a href="{{ route('portal.community') }}" class="{{ request()->routeIs('portal.community') ? 'active' : '' }}"><i class="fa-solid fa-comments"></i> Cohort Space</a>
                <a href="{{ route('directory') }}"><i class="fa-solid fa-arrow-up-right-from-square"></i> Public Directory</a>
                @if($portalUser?->is_admin)
                    <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-shield"></i> Admin Dashboard</a>
                @endif
            </nav>

            <div class="portal-logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="portal-btn secondary" type="submit">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="portal-main">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
