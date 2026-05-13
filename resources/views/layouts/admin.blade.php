<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin E-Learning')</title>
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}">
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>E-Learning Admin</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="/admin/dashboard" class="nav-item">
                    <span class="icon">📊</span>
                    Dashboard
                </a>
                <a href="/admin/upload-speaking" class="nav-item active">
                    <span class="icon">📤</span>
                    Upload Materi
                </a>
                <a href="/materials" class="nav-item">
                    <span class="icon">📚</span>
                    Daftar Materi
                </a>
                <a href="/admin/users" class="nav-item">
                    <span class="icon">👥</span>
                    Kelola User
                </a>
                <a href="/admin/settings" class="nav-item">
                    <span class="icon">⚙️</span>
                    Pengaturan
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="/logout" class="nav-item logout">
                    <span class="icon">🚪</span>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="content-header">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <div class="user-info">
                    <span>Admin User</span>
                    <div class="avatar">A</div>
                </div>
            </header>

            <!-- Content -->
            <div class="content-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        ✓ {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        ✗ {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
