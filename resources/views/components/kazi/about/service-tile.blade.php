@props([
    'title' => '',
])

<div
    class="about-3d-card card border-0 p-4 h-100 shadow-sm"
    data-aos="fade-up"
    data-aos-duration="900"
>
    <div class="about-service-top mb-3">
        <span class="about-service-badge">
            <i class="fa-solid fa-gear"></i>
        </span>
    </div>

    <h5 class="fw-bold mb-0">{{ $title }}</h5>
</div>

