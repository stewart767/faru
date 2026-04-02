@extends('admin.layout')

@section('header', 'Manage About Page')

@section('content')
<div class="card p-4">
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" id="aboutAdminForm">
        @csrf

        <div class="row g-3">
            <div class="col-md-8">
                <h4 class="fw-bold text-dark mb-3">About Page Content</h4>
            </div>
            <div class="col-md-4">
                <div class="text-md-end mb-3">
                    <button type="submit" class="btn btn-primary fw-bold px-4">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Save Changes
                    </button>
                </div>
            </div>
        </div>

        <hr>

        {{-- Section toggles --}}
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-3">Section Visibility</h5>
            <div class="row g-2">
                @foreach([
                    'show_hero' => 'Hero',
                    'show_company_overview' => 'Company Overview',
                    'show_mission_vision' => 'Mission & Vision',
                    'show_core_values' => 'Core Values',
                    'show_services' => 'Services Highlight',
                    'show_why_choose_us' => 'Why Choose Us',
                    'show_cta' => 'Call To Action',
                ] as $field => $label)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="{{ $field }}"
                                value="1"
                                id="{{ $field }}"
                                @checked(old($field, $about->{$field}))
                            >
                            <label class="form-check-label fw-semibold" for="{{ $field }}">{{ $label }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Hero --}}
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-3">Hero Section</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Hero Title</label>
                    <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $about->hero_title) }}" required>
                    @error('hero_title')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Hero Subtitle</label>
                    <input type="text" name="hero_subtitle" class="form-control" value="{{ old('hero_subtitle', $about->hero_subtitle) }}" required>
                    @error('hero_subtitle')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">Background Image</label>
                    <input type="file" name="hero_image" class="form-control" accept="image/*">
                    @error('hero_image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @if(!empty($about->hero_image))
                        <div class="mt-3">
                            <div class="fw-semibold text-muted mb-2">Current Image</div>
                            <img src="{{ asset('storage/' . $about->hero_image) }}" class="img-fluid rounded shadow-sm" style="max-height: 240px; object-fit: cover;">
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Company Overview --}}
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-3">Company Overview</h5>
            @error('legacy_content')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror
            <textarea
                id="company_overview_editor"
                name="legacy_content"
                class="form-control wysiwyg"
                rows="8"
                required
            >{{ old('legacy_content', $about->legacy_content) }}</textarea>
        </div>

        {{-- Mission & Vision --}}
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-3">Mission & Vision</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Mission Title</label>
                    <input type="text" name="mission_title" class="form-control" value="{{ old('mission_title', $about->mission_title) }}" required>
                    @error('mission_title')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <label class="form-label fw-bold mt-3">Mission Content</label>
                    @error('mission_content')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror
                    <textarea
                        id="mission_content_editor"
                        name="mission_content"
                        class="form-control wysiwyg"
                        rows="6"
                        required
                    >{{ old('mission_content', $about->mission_content) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Vision Title</label>
                    <input type="text" name="vision_title" class="form-control" value="{{ old('vision_title', $about->vision_title) }}" required>
                    @error('vision_title')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <label class="form-label fw-bold mt-3">Vision Content</label>
                    @error('vision_content')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror
                    <textarea
                        id="vision_content_editor"
                        name="vision_content"
                        class="form-control wysiwyg"
                        rows="6"
                        required
                    >{{ old('vision_content', $about->vision_content) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Core Values --}}
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-3">Core Values (4 Cards)</h5>
            @error('core_values')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <div id="coreValuesList">
                @foreach($coreValues as $i => $cv)
                    <div class="core-value-row card p-3 mb-3" data-core-value-row>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="fw-semibold text-muted">
                                Core Value {{ $i + 1 }}
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm remove-core-value">
                                <i class="fa-solid fa-trash me-1"></i> Remove
                            </button>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Title</label>
                                <input
                                    type="text"
                                    class="form-control core-value-title"
                                    name="core_values[{{ $i }}][title]"
                                    value="{{ old("core_values.$i.title", $cv['title'] ?? '') }}"
                                    required
                                >
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Icon (FontAwesome classes)</label>
                                <input
                                    type="text"
                                    class="form-control core-value-icon"
                                    name="core_values[{{ $i }}][icon]"
                                    value="{{ old("core_values.$i.icon", $cv['icon'] ?? '') }}"
                                    placeholder="fa-solid fa-shield-halved"
                                    required
                                >
                                <div class="text-muted small mt-1">Example: <code>fa-solid fa-shield-halved</code></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex gap-2 mt-2">
                <button type="button" class="btn btn-outline-primary fw-bold" id="addCoreValueBtn">
                    <i class="fa-solid fa-plus me-2"></i>Add Core Value
                </button>
                <div class="text-muted align-self-center small">
                    You must submit exactly 4 items.
                </div>
            </div>
        </div>

        {{-- Services List --}}
        <div class="mb-4">
            <h5 class="fw-bold text-dark mb-3">Services List (4 Items)</h5>
            @error('services')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <div id="servicesList">
                @foreach($services as $i => $service)
                    <div class="service-row card p-3 mb-3" data-service-row>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="fw-semibold text-muted">
                                Service {{ $i + 1 }}
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm remove-service">
                                <i class="fa-solid fa-trash me-1"></i> Remove
                            </button>
                        </div>

                        <label class="form-label fw-bold">Service Title</label>
                        <input
                            type="text"
                            class="form-control service-title"
                            name="services[{{ $i }}][title]"
                            value="{{ old("services.$i.title", $service['title'] ?? '') }}"
                            required
                        >
                    </div>
                @endforeach
            </div>

            <div class="d-flex gap-2 mt-2">
                <button type="button" class="btn btn-outline-primary fw-bold" id="addServiceBtn">
                    <i class="fa-solid fa-plus me-2"></i>Add Service
                </button>
                <div class="text-muted align-self-center small">
                    You must submit exactly 4 items.
                </div>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary fw-bold px-4">
                <i class="fa-solid fa-floppy-disk me-2"></i> Save Changes
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#company_overview_editor',
        height: 320,
        menubar: false,
        plugins: 'link lists',
        toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link'
    });

    tinymce.init({
        selector: '#mission_content_editor',
        height: 260,
        menubar: false,
        plugins: 'link lists',
        toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link'
    });

    tinymce.init({
        selector: '#vision_content_editor',
        height: 260,
        menubar: false,
        plugins: 'link lists',
        toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link'
    });

    function reindexCoreValues() {
        const rows = document.querySelectorAll('[data-core-value-row]');
        rows.forEach((row, idx) => {
            row.querySelector('.core-value-title').name = `core_values[${idx}][title]`;
            row.querySelector('.core-value-icon').name = `core_values[${idx}][icon]`;
        });
    }

    function ensureCoreValuesCount() {
        const list = document.getElementById('coreValuesList');
        const rows = list.querySelectorAll('[data-core-value-row]');

        while (rows.length < 4) {
            const idx = rows.length;
            const div = document.createElement('div');
            div.className = 'core-value-row card p-3 mb-3';
            div.setAttribute('data-core-value-row', '');
            div.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold text-muted">Core Value ${idx + 1}</div>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-core-value">
                        <i class="fa-solid fa-trash me-1"></i> Remove
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" class="form-control core-value-title" name="core_values[${idx}][title]" value="" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Icon (FontAwesome classes)</label>
                        <input type="text" class="form-control core-value-icon" name="core_values[${idx}][icon]" value="" placeholder="fa-solid fa-shield-halved" required>
                        <div class="text-muted small mt-1">Example: <code>fa-solid fa-shield-halved</code></div>
                    </div>
                </div>
            `;
            list.appendChild(div);
        }

        // No need to trim: validation will fail if over 4, but UI prevents adding more.
        reindexCoreValues();
    }

    function ensureServicesCount() {
        const list = document.getElementById('servicesList');
        const rows = list.querySelectorAll('[data-service-row]');
        while (rows.length < 4) {
            const idx = rows.length;
            const div = document.createElement('div');
            div.className = 'service-row card p-3 mb-3';
            div.setAttribute('data-service-row', '');
            div.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold text-muted">Service ${idx + 1}</div>
                    <button type="button" class="btn btn-outline-danger btn-sm remove-service">
                        <i class="fa-solid fa-trash me-1"></i> Remove
                    </button>
                </div>
                <label class="form-label fw-bold">Service Title</label>
                <input type="text" class="form-control service-title" name="services[${idx}][title]" value="" required>
            `;
            list.appendChild(div);
        }
        reindexServices();
    }

    function reindexServices() {
        const rows = document.querySelectorAll('[data-service-row]');
        rows.forEach((row, idx) => {
            row.querySelector('.service-title').name = `services[${idx}][title]`;
        });
    }

    function setupDynamicLists() {
        const coreList = document.getElementById('coreValuesList');
        const servicesList = document.getElementById('servicesList');
        const addCoreBtn = document.getElementById('addCoreValueBtn');
        const addServiceBtn = document.getElementById('addServiceBtn');

        coreList.addEventListener('click', (e) => {
            if (!e.target.closest('.remove-core-value')) return;
            e.target.closest('[data-core-value-row]').remove();
            reindexCoreValues();
        });

        servicesList.addEventListener('click', (e) => {
            if (!e.target.closest('.remove-service')) return;
            e.target.closest('[data-service-row]').remove();
            reindexServices();
        });

        addCoreBtn.addEventListener('click', () => {
            const rows = coreList.querySelectorAll('[data-core-value-row]');
            if (rows.length >= 4) return;
            ensureCoreValuesCount();
        });

        addServiceBtn.addEventListener('click', () => {
            const rows = servicesList.querySelectorAll('[data-service-row]');
            if (rows.length >= 4) return;
            ensureServicesCount();
        });
    }

    setupDynamicLists();

    document.getElementById('aboutAdminForm').addEventListener('submit', function () {
        // Ensure TinyMCE writes editor content back into the underlying textareas.
        if (window.tinymce) {
            tinymce.triggerSave();
        }
        ensureCoreValuesCount();
        ensureServicesCount();
        // Ensure checkbox values are sent as booleans via presence.
    });
</script>
@endsection

