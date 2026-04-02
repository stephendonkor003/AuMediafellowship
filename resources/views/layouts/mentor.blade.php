<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mentor Portal') - AU Media Fellowship</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    @stack('styles')
</head>
<body class="portal-body mentor-body">
    @php $mentorUser = auth()->user(); @endphp
    <div class="portal-layout">
        <aside class="portal-sidebar mentor-sidebar">
            <div class="portal-brand">
                <img src="{{ asset('images/flagships/au.png') }}" alt="African Union logo">
                <div>
                    <strong>AU Media Fellowship</strong>
                    <span>Mentor Workspace</span>
                </div>
            </div>

            <div class="portal-user-card">
                <strong>{{ $mentorUser?->name }}</strong>
                <span>{{ $mentorUser?->email }}</span>
            </div>

            <nav class="portal-nav">
                <a href="{{ route('mentor.dashboard') }}" class="{{ request()->routeIs('mentor.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
                <a href="{{ route('mentor.fellows') }}" class="{{ request()->routeIs('mentor.fellows') ? 'active' : '' }}"><i class="fa-solid fa-users"></i> Assigned Fellows</a>
                <a href="{{ route('mentor.reports') }}" class="{{ request()->routeIs('mentor.reports') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i> Reports</a>
                <a href="{{ route('mentor.projects') }}" class="{{ request()->routeIs('mentor.projects') ? 'active' : '' }}"><i class="fa-solid fa-photo-film"></i> Projects</a>
                <a href="{{ route('mentor.notes') }}" class="{{ request()->routeIs('mentor.notes') ? 'active' : '' }}"><i class="fa-solid fa-notes-medical"></i> Mentor Notes</a>
                <a href="{{ route('directory') }}"><i class="fa-solid fa-arrow-up-right-from-square"></i> Public Directory</a>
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
