@extends('layouts.app')

@section('title', $about->hero_title)

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <style>
        .about-hero {
            position: relative;
            background-position: center;
            background-size: cover;
            overflow: hidden;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(11, 43, 84, 0.92), rgba(17, 17, 17, 0.65));
            z-index: 0;
        }

        .about-hero .about-hero-inner {
            position: relative;
            z-index: 1;
            padding: 130px 0 90px;
            min-height: 70vh;
            display: flex;
            align-items: center;
        }

        .about-glow {
            position: absolute;
            width: 680px;
            height: 680px;
            background: radial-gradient(circle at 30% 30%, rgba(247, 168, 0, .28), transparent 55%);
            filter: blur(20px);
            right: -280px;
            top: -320px;
            z-index: 0;
        }

        .about-section-title {
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #f7a800;
            font-size: 0.95rem;
        }

        .about-section-heading {
            font-weight: 900;
            color: #0b2b54;
        }

        .about-3d-card {
            border-radius: 16px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
            border: 1px solid rgba(11, 43, 84, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
            transform-style: preserve-3d;
            transition: transform .35s ease, box-shadow .35s ease, background .35s ease;
        }

        .about-3d-card:hover {
            transform: translateY(-10px) rotateX(3deg) rotateY(-3deg);
            box-shadow: 0 22px 60px rgba(0, 0, 0, 0.12);
            background: linear-gradient(180deg, rgba(247, 168, 0, 0.09), rgba(255, 255, 255, 0.95));
        }

        .about-icon-circle {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: -8px;
            background: radial-gradient(circle at 30% 30%, rgba(247, 168, 0, 0.25), rgba(11, 43, 84, 0.08));
            border: 1px solid rgba(247, 168, 0, 0.18);
        }

        .about-icon-circle i {
            font-size: 2.2rem;
            color: #f7a800;
        }

        .about-mission-card {
            background: linear-gradient(135deg, rgba(11, 43, 84, 0.96), rgba(11, 43, 84, 0.65));
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .about-service-top .about-service-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(247, 168, 0, 0.12);
            color: #f7a800;
            border: 1px solid rgba(247, 168, 0, 0.18);
        }

        .about-why li {
            margin-bottom: 12px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .about-why li i {
            color: #f7a800;
            margin-top: 3px;
        }

        .about-cta {
            background: linear-gradient(135deg, rgba(11, 43, 84, 0.96), rgba(11, 43, 84, 0.6));
            border-top: 6px solid rgba(247, 168, 0, 0.85);
        }
    </style>
@endpush

@php
    $heroImageUrl = $about->hero_image
        ? asset('storage/' . $about->hero_image)
        : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=2000&auto=format&fit=crop';
@endphp

@section('content')
    @if($about->show_hero)
        <section
            class="about-hero text-white"
            style="
                background-image: url('{{ $heroImageUrl }}');
            "
        >
            <div class="about-glow"></div>
            <div class="about-hero-inner">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div
                                data-aos="zoom-in"
                                data-aos-duration="1100"
                                data-aos-once="true"
                            >
                                <h1 class="display-4 fw-bolder mb-3" style="text-transform: uppercase;">
                                    {{ $about->hero_title }}
                                </h1>
                                <p class="lead text-light mb-0 opacity-90">
                                    {{ $about->hero_subtitle }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if($about->show_company_overview)
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="900">
                    <div class="about-section-title">{{ $about->company_overview_heading }}</div>
                    <h2 class="about-section-heading mt-2 fw-bolder">{{ $about->legacy_title ?? $about->company_overview_heading }}</h2>
                </div>

                <div class="row g-4 align-items-start">
                    <div class="col-lg-9">
                        <div class="about-3d-card p-4 p-lg-5" data-aos="fade-right" data-aos-duration="900">
                            {!! $about->legacy_content !!}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if($about->show_mission_vision)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="900">
                    <div class="about-section-title">{{ $about->mission_vision_heading }}</div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="about-3d-card about-mission-card p-4 h-100" data-aos="flip-left" data-aos-duration="900">
                            <h3 class="fw-bolder mb-3">{{ $about->mission_title }}</h3>
                            <p class="text-light opacity-90 mb-0">{!! $about->mission_content !!}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="about-3d-card about-mission-card p-4 h-100" data-aos="flip-right" data-aos-duration="900">
                            <h3 class="fw-bolder mb-3">{{ $about->vision_title }}</h3>
                            <p class="text-light opacity-90 mb-0">{!! $about->vision_content !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if($about->show_core_values)
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="900">
                    <div class="about-section-title">{{ $about->core_values_heading }}</div>
                </div>

                <div class="row g-4">
                    @foreach(array_slice($about->core_values ?? [], 0, 4) as $value)
                        <div class="col-md-6 col-lg-3">
                            <x-kazi.about.value-card :icon="$value['icon'] ?? ''" :title="$value['title'] ?? ''" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($about->show_services)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="900">
                    <div class="about-section-title">{{ $about->services_heading }}</div>
                </div>

                <div class="row g-4">
                    @foreach(array_slice($about->services ?? [], 0, 4) as $service)
                        <div class="col-md-6 col-lg-3">
                            <x-kazi.about.service-tile :title="$service['title'] ?? ''" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if($about->show_why_choose_us)
        <section class="py-5">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-5" data-aos="fade-right" data-aos-duration="900">
                        <div class="about-3d-card p-4 h-100 text-center">
                            <div class="about-section-title mb-3">{{ $about->why_choose_us_heading }}</div>
                            <h3 class="fw-bolder text-dark mb-0">{{ $about->why_choose_us_heading }}</h3>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <ul class="list-unstyled about-why p-0 m-0">
                            @foreach(array_slice($about->why_choose_us ?? [], 0, 4) as $item)
                                <li data-aos="fade-up" data-aos-duration="900">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span class="text-secondary fw-semibold">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if($about->show_cta)
        <section class="py-5 about-cta">
            <div class="container text-center text-white">
                <h2 class="fw-bolder mb-2" data-aos="fade-up" data-aos-duration="900">
                    {{ $about->cta_heading }}
                </h2>
                <a
                    href="{{ route('contact') }}"
                    class="btn btn-warning btn-lg fw-bold px-5 py-3 mt-4 rounded-pill shadow"
                    data-aos="zoom-in"
                    data-aos-duration="900"
                >
                    {{ $about->cta_button_text }}
                </a>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
@endpush

