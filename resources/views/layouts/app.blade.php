
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Library Management System</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="app-layout">

        <!-- Sidebar -->
        <aside class="sidebar">

            <div class="sidebar-brand">
                <div class="brand-icon">L</div>

                <div class="brand-text">
                    <h2>LibraHub</h2>
                    <span>Library Management</span>
                </div>
            </div>

            <div class="sidebar-section">
                <span class="sidebar-label">MAIN MENU</span>

                <nav class="sidebar-nav">

                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="nav-icon">▦</span>
                        Dashboard
                    </a>

                    <a href="{{ route('books.index') }}"
                       class="{{ request()->routeIs('books.*') ? 'active' : '' }}">
                        <span class="nav-icon">▤</span>
                        Books
                    </a>

                    <a href="{{ route('borrowings.index') }}"
                       class="{{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                        <span class="nav-icon">⇄</span>
                        Borrowing Records
                    </a>

                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="sidebar-footer-icon">L</div>
                <div>
                    <strong>Library System</strong>
                    <span>Management Portal</span>
                </div>
            </div>

        </aside>

        <!-- Main Content -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <h3>Library Management System</h3>
                    <p>Manage your library efficiently</p>
                </div>

                <div class="topbar-right">
                    <span class="system-status"></span>
                    <span>System Online</span>
                </div>
            </header>

            <div class="page-container">
                @yield('content')
            </div>

            <footer class="main-footer">
                Library Management System &copy; {{ date('Y') }}
            </footer>

        </main>

    </div>

</body>
</html>
