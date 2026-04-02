<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Faru Mining & Construction - @yield('title', 'Excellence in Mining')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top faru-navbar transition-all">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-warning" href="{{ route('home') }}">
                @if(isset($globalSettings['site_logo']) && $globalSettings['site_logo'])
                    <img src="{{ \App\Support\Media::url($globalSettings['site_logo']) }}" alt="{{ $globalSettings['site_name'] ?? 'FARU' }}" style="max-height: 40px; object-fit: contain;">
                @else
                    <i class="fa-solid fa-helmet-safety me-2"></i>{{ $globalSettings['site_name'] ?? 'FARU' }}
                @endif
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active text-warning' : 'text-white' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active text-warning' : 'text-white' }}" href="{{ route('about') }}">About Us</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active text-warning' : 'text-white' }}" href="{{ route('services') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('projects') ? 'active text-warning' : 'text-white' }}" href="{{ route('projects') }}">Projects</a></li>
                    <li class="nav-item mt-2 mt-lg-0"><a class="nav-link btn btn-warning text-dark px-4 ms-lg-3 fw-bold rounded-pill hover-lift" href="{{ route('contact') }}">Get a Quote</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="min-vh-100">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="faru-footer text-white pt-5 pb-3 mt-5 shadow-lg">
        <div class="container">
            <div class="row pt-4">
                <div class="col-lg-4 col-md-6 mb-4 pe-lg-5">
                    <h4 class="text-warning fw-bolder mb-3">
                        @if(isset($globalSettings['site_logo']) && $globalSettings['site_logo'])
                            <img src="{{ \App\Support\Media::url($globalSettings['site_logo']) }}" alt="{{ $globalSettings['site_name'] ?? 'FARU MINING' }}" style="max-height: 50px; object-fit: contain;">
                        @else
                            <i class="fa-solid fa-helmet-safety me-2"></i>{{ $globalSettings['site_name'] ?? 'FARU MINING' }}
                        @endif
                    </h4>
                    <p class="text-secondary opacity-75 fw-light lh-lg">{{ $globalSettings['footer_about_text'] ?? 'Building the future. Mining excellence. We deliver premium industrial and construction services globally with uncompromising commitment to safety.' }}</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="{{ $globalSettings['social_linkedin'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary rounded-circle"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="{{ $globalSettings['social_twitter'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary rounded-circle"><i class="fa-brands fa-twitter"></i></a>
                        <a href="{{ $globalSettings['social_facebook'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary rounded-circle"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="fw-bold mb-4 text-white">Quick Links</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="{{ route('about') }}" class="text-decoration-none text-secondary hover-text-warning transition-all">About Company</a></li>
                        <li class="mb-2"><a href="{{ route('services') }}" class="text-decoration-none text-secondary hover-text-warning transition-all">Our Services</a></li>
                        <li class="mb-2"><a href="{{ route('projects') }}" class="text-decoration-none text-secondary hover-text-warning transition-all">Completed Projects</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}" class="text-decoration-none text-secondary hover-text-warning transition-all">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="fw-bold mb-4 text-white">Services</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="{{ route('services') }}" class="text-decoration-none text-secondary hover-text-warning transition-all">Mining Operations</a></li>
                        <li class="mb-2"><a href="{{ route('services') }}" class="text-decoration-none text-secondary hover-text-warning transition-all">Civil Construction</a></li>
                        <li class="mb-2"><a href="{{ route('services') }}" class="text-decoration-none text-secondary hover-text-warning transition-all">Earthworks</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold mb-4 text-white">Contact Info</h5>
                    <div class="d-flex mb-3 align-items-center">
                        <div class="bg-dark p-3 rounded text-warning me-3">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <p class="text-secondary mb-0">{{ $globalSettings['contact_address'] ?? '124 Industrial Ave, Mining District, NY 10001' }}</p>
                    </div>
                    <div class="d-flex mb-3 align-items-center">
                        <div class="bg-dark p-3 rounded text-warning me-3">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <p class="text-secondary mb-0">{{ $globalSettings['contact_phone'] ?? '+1 (800) 555-FARU' }}</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-dark p-3 rounded text-warning me-3">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <p class="text-secondary mb-0">{{ $globalSettings['contact_email'] ?? 'info@farumining.com' }}</p>
                    </div>
                </div>
            </div>
            <hr class="border-secondary my-4 opacity-25">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-secondary small">
                <div>&copy; {{ date('Y') }} {{ $globalSettings['footer_copyright'] ?? 'Faru Mining & Construction. All Rights Reserved.' }}</div>
                <div class="mt-2 mt-md-0">
                    <a href="{{ $globalSettings['footer_privacy_url'] ?? '#' }}" class="text-secondary text-decoration-none me-3 hover-text-warning">Privacy Policy</a>
                    <a href="{{ $globalSettings['footer_terms_url'] ?? '#' }}" class="text-secondary text-decoration-none hover-text-warning">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>
