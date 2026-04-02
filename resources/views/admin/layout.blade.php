<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Super Admin - Faru Mining</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .sidebar-bg { background-color: #0b2b54; color: white;}
        .sidebar { min-height: 100vh; padding-top: 20px;}
        .sidebar .nav-link, .offcanvas .nav-link { color: rgba(255,255,255,0.8); transition: 0.2s; font-weight: 600; padding: 12px 20px;}
        .sidebar .nav-link:hover, .sidebar .nav-link.active, .offcanvas .nav-link:hover, .offcanvas .nav-link.active { background-color: rgba(255,255,255,0.1); color: #f7a800; border-left: 4px solid #f7a800;}
        .topbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 30px;}
        .card { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.02); border-radius: 8px;}
        
        @media (max-width: 767.98px) {
            .sidebar { display: none; }
            .topbar { padding: 15px; }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 flex-nowrap">
        <!-- Sidebar (Desktop) -->
        <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 sidebar-bg sidebar">
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100 position-fixed" style="width: inherit; max-width: 250px;">
                <h4 class="text-center text-warning fw-bold w-100 mb-4 pb-3 border-bottom border-secondary d-none d-sm-block">
                    <i class="fa-solid fa-helmet-safety me-2"></i>FARU ADMIN
                </h4>
                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100" id="menu">
                    <li class="nav-item w-100">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fa-solid fa-gauge-high me-2"></i> <span class="d-none d-sm-inline">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                            <i class="fa-solid fa-cubes me-2"></i> <span class="d-none d-sm-inline">Services</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">
                            <i class="fa-solid fa-building me-2"></i> <span class="d-none d-sm-inline">Projects</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">
                            <i class="fa-solid fa-file-lines me-2"></i> <span class="d-none d-sm-inline">Pages</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.about.*') ? 'active' : '' }}" href="{{ route('admin.about.edit') }}">
                            <i class="fa-solid fa-building-columns me-2"></i> <span class="d-none d-sm-inline">About</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') ?? '#' }}">
                            <i class="fa-solid fa-envelope me-2"></i> <span class="d-none d-sm-inline">Messages</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}">
                            <i class="fa-solid fa-images me-2"></i> <span class="d-none d-sm-inline">Sliders</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') ?? '#' }}">
                            <i class="fa-solid fa-cog me-2"></i> <span class="d-none d-sm-inline">Settings</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-2">
                        <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">
                            <i class="fa-solid fa-user-gear me-2"></i> <span class="d-none d-sm-inline">My Profile</span>
                        </a>
                    </li>
                    <li class="nav-item w-100 mt-5">
                        <form method="POST" action="{{ route('admin.logout') }}" class="d-block w-100">
                            @csrf
                            <button type="submit" class="nav-link text-danger border-0 bg-transparent text-start w-100">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> <span class="d-none d-sm-inline">Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col py-3">
            <!-- Topbar -->
            <div class="topbar d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <button class="btn btn-primary d-md-none me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-dark d-none d-sm-block">@yield('header', 'Dashboard')</h5>
                </div>
                <div class="d-flex align-items-center">
                    <a href="{{ route('admin.profile.edit') }}" class="text-secondary fw-semibold me-3 text-decoration-none hover-text-warning d-none d-md-inline">
                        <i class="fa-solid fa-user-gear me-2"></i>{{ auth()->user()->name ?? 'Super Admin' }}
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-primary btn-sm fw-bold me-2">View Site</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm fw-bold" title="Logout">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Page Content -->
            <div class="px-3 px-md-4">
                <h5 class="mb-4 fw-bold text-dark d-block d-sm-none">@yield('header', 'Dashboard')</h5>
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fa-solid fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
</div>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start sidebar-bg" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom border-secondary mb-3">
        <h5 class="offcanvas-title text-warning fw-bold" id="mobileSidebarLabel"><i class="fa-solid fa-helmet-safety me-2"></i>FARU ADMIN</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav flex-column position-sticky top-0 w-100">
            <li class="nav-item w-100">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-gauge-high me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item w-100 mt-2">
                <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                    <i class="fa-solid fa-cubes me-2"></i> Services
                </a>
            </li>
            <li class="nav-item w-100 mt-2">
                <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">
                    <i class="fa-solid fa-building me-2"></i> Projects
                </a>
            </li>
            <li class="nav-item w-100 mt-2">
                <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">
                    <i class="fa-solid fa-file-lines me-2"></i> Pages
                </a>
            </li>
            <li class="nav-item w-100 mt-2">
                <a class="nav-link {{ request()->routeIs('admin.about.*') ? 'active' : '' }}" href="{{ route('admin.about.edit') }}">
                    <i class="fa-solid fa-building-columns me-2"></i> About
                </a>
            </li>
            <li class="nav-item w-100 mt-2">
                <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') ?? '#' }}">
                    <i class="fa-solid fa-envelope me-2"></i> Messages
                </a>
            </li>
            <li class="nav-item w-100 mt-2">
                <a class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}">
                    <i class="fa-solid fa-images me-2"></i> Sliders
                </a>
            </li>
            <li class="nav-item w-100 mt-2">
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') ?? '#' }}">
                    <i class="fa-solid fa-cog me-2"></i> Settings
                </a>
            </li>
            <li class="nav-item w-100 mt-2">
                <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">
                    <i class="fa-solid fa-user-gear me-2"></i> My Profile
                </a>
            </li>
            <li class="nav-item w-100 mt-5">
                <form method="POST" action="{{ route('admin.logout') }}" class="d-block w-100">
                    @csrf
                    <button type="submit" class="nav-link text-danger border-0 bg-transparent text-start w-100">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
