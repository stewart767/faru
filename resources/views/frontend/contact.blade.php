@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<!-- Page Header -->
<section class="bg-dark text-white py-5 mt-5" style="background-image: linear-gradient(rgba(11,43,84,0.85), rgba(11,43,84,0.85)), url('https://images.unsplash.com/photo-1589939705384-5185137a7f0f?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bolder text-warning">{{ $globalSettings['contact_page_title'] ?? 'Contact Us' }}</h1>
        <p class="lead text-light mb-0">{{ $globalSettings['contact_page_subtitle'] ?? 'Connect with our engineering experts.' }}</p>
    </div>
</section>

<section class="py-5 my-5">
    <div class="container py-4">
        <div class="row">
            <!-- Contact Details -->
            <div class="col-lg-5 mb-5 mb-lg-0 pe-lg-5">
                <h5 class="text-warning fw-bold text-uppercase mb-2">Get In Touch</h5>
                <h2 class="section-title mb-4">We Build The Future. <br>Reach Out Today.</h2>
                <p class="text-secondary mb-5 lh-lg">{{ $globalSettings['contact_page_intro'] ?? 'Whether you are looking for mining operations, heavy logistics, or civil engineering, Faru is ready to mobilize. Drop us a message, and our project managers will respond promptly.' }}</p>
                
                <div class="d-flex mb-4 align-items-center">
                    <div class="bg-primary p-3 rounded-circle text-warning shadow-sm me-4 d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-location-dot fs-4"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">Head Office</h4>
                        <p class="text-secondary mb-0">{{ $globalSettings['contact_address'] ?? '124 Industrial Ave, Mining District, NY 10001' }}</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4 align-items-center">
                    <div class="bg-primary p-3 rounded-circle text-warning shadow-sm me-4 d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-phone fs-4"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">Phone</h4>
                        <p class="text-secondary mb-0">{{ $globalSettings['contact_phone'] ?? '+1 (800) 555-FARU' }}</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-center">
                    <div class="bg-primary p-3 rounded-circle text-warning shadow-sm me-4 d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-envelope fs-4"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">Email</h4>
                        <p class="text-secondary mb-0">{{ $globalSettings['contact_email'] ?? 'info@farumining.com' }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="bg-white p-5 rounded shadow-lg border-top border-warning border-5 position-relative">
                    <h3 class="fw-bolder mb-4">Send Us A Message</h3>
                    
                    @if(session('success'))
                        <div class="alert alert-success fw-bold text-center">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                        </div>
                    @endif
                    
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-semibold mb-2 text-dark">Full Name *</label>
                                <input type="text" name="name" class="form-control bg-light py-3 border-0" placeholder="John Doe" required>
                                @error('name')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold mb-2 text-dark">Email Address *</label>
                                <input type="email" name="email" class="form-control bg-light py-3 border-0" placeholder="john@example.com" required>
                                @error('email')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-12">
                                <label class="fw-semibold mb-2 text-dark">Subject</label>
                                <input type="text" name="subject" class="form-control bg-light py-3 border-0" placeholder="Project Inquiry / Equipment Needs">
                            </div>
                            <div class="col-12">
                                <label class="fw-semibold mb-2 text-dark">Message *</label>
                                <textarea name="content" class="form-control bg-light py-3 border-0" rows="5" placeholder="Tell us about your requirements..." required></textarea>
                                @error('content')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-warning btn-lg fw-bold px-5 py-3 shadow hover-lift text-dark transition-all">Submit Message <i class="fa-solid fa-paper-plane ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Maps Container Placeholder -->
<div class="container-fluid p-0">
    <iframe src="{{ $globalSettings['contact_map_embed_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.6175440626356!2d-73.98822008459392!3d40.74844047932782!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQ0JzU0LjQiTiA3M8KwNTknMDkuNyJX!5e0!3m2!1sen!2sus!4v1606161109923!5m2!1sen!2sus' }}" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" class="mb-n5 d-block position-relative" style="z-index:-1;"></iframe>
</div>

@endsection
