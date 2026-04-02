@props([
    'icon' => '',
    'title' => '',
])

<div
    class="about-3d-card card border-0 p-4 h-100 text-center shadow-sm"
    data-aos="flip-up"
    data-aos-duration="900"
>
    <div class="about-icon-circle mx-auto mb-4">
        @if(!empty($icon))
            <i class="{{ $icon }}"></i>
        @endif
    </div>

    <h5 class="fw-bold mb-0">{{ $title }}</h5>
</div>

