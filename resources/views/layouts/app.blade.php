<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Employee Management') }}</title>

        <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    </head>
    <body>
        <div id="app-wrapper">
            <!-- Sidebar -->
            <aside id="sidebar">
                <div id="sidebar-brand">
                    <a href="{{ route('dashboard') }}">
                        {{ config('app.name', 'EMS Admin') }}
                    </a>
                    <span>Admin Panel</span>
                </div>

                <nav id="sidebar-nav">
                    <div class="sidebar-section-label">Menu</div>

                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('employees.index') }}"
                       class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                        Employees
                    </a>

                    <a href="{{ route('departments.index') }}"
                       class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                        Departments
                    </a>
                </nav>

                <div id="sidebar-footer">
                    <div id="sidebar-user">
                        <div id="sidebar-user-name">{{ Auth::user()->name }}</div>
                        <div id="sidebar-user-email">{{ Auth::user()->email }}</div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-logout">
                            Log Out
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <div id="main-container">
                <header id="topbar">
                    <div id="topbar-left">
                        <button type="button" id="menu-toggle-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">
                            Menu
                        </button>
                        <h1 id="page-title">
                            @isset($header)
                                {{ $header }}
                            @else
                                Admin Panel
                            @endisset
                        </h1>
                    </div>

                    <div id="topbar-actions">
                        <a href="{{ route('profile.edit') }}" class="btn btn-secondary btn-sm">
                            Profile
                        </a>
                    </div>
                </header>

                <main id="page-content">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-error">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
