@extends('admin.layout')
@section('header', 'Site Settings')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card p-4">
            <h5 class="fw-bold mb-4 border-bottom pb-3"><i class="fa-solid fa-gears text-warning me-2"></i> Global Configuration</h5>
            
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <h6 class="fw-bold text-primary mb-3">General Details</h6>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Site Name</label>
                    <div class="col-sm-9">
                        <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'Faru Mining & Construction' }}">
                    </div>
                </div>
                
                <div class="mb-4 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Short Description</label>
                    <div class="col-sm-9">
                        <textarea name="site_description" class="form-control" rows="3">{{ $settings['site_description'] ?? 'Building the future. Mining excellence.' }}</textarea>
                    </div>
                </div>

                <div class="mb-4 row align-items-center">
                    <label class="col-sm-3 col-form-label fw-semibold">Company Logo</label>
                    <div class="col-sm-9">
                        @if(isset($settings['site_logo']))
                            <div class="mb-2">
                                <img src="{{ \App\Support\Media::url($settings['site_logo']) }}" alt="Current Logo" class="img-thumbnail" style="max-height: 80px;">
                            </div>
                        @endif
                        <input type="file" name="site_logo" class="form-control" accept="image/*">
                        <small class="text-muted">Upload a new logo to replace the current one. Recommended: Transparent PNG.</small>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">Contact Information</h6>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Contact Email</label>
                    <div class="col-sm-9">
                        <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] ?? 'info@farumining.com' }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Phone Number</label>
                    <div class="col-sm-9">
                        <input type="text" name="contact_phone" class="form-control" value="{{ $settings['contact_phone'] ?? '+1 (800) 555-FARU' }}">
                    </div>
                </div>

                <div class="mb-4 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Physical Address</label>
                    <div class="col-sm-9">
                        <textarea name="contact_address" class="form-control" rows="2">{{ $settings['contact_address'] ?? '124 Industrial Ave, Mining District, NY 10001' }}</textarea>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">Contact Page Content</h6>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Contact Page Title</label>
                    <div class="col-sm-9">
                        <input type="text" name="contact_page_title" class="form-control" value="{{ $settings['contact_page_title'] ?? 'Contact Us' }}">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Contact Page Subtitle</label>
                    <div class="col-sm-9">
                        <input type="text" name="contact_page_subtitle" class="form-control" value="{{ $settings['contact_page_subtitle'] ?? 'Connect with our engineering experts.' }}">
                    </div>
                </div>
                <div class="mb-4 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Contact Intro Text</label>
                    <div class="col-sm-9">
                        <textarea name="contact_page_intro" class="form-control" rows="3">{{ $settings['contact_page_intro'] ?? 'Whether you are looking for mining operations, heavy logistics, or civil engineering, Faru is ready to mobilize. Drop us a message, and our project managers will respond promptly.' }}</textarea>
                    </div>
                </div>
                <div class="mb-4 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Google Map Embed URL</label>
                    <div class="col-sm-9">
                        <input type="url" name="contact_map_embed_url" class="form-control" value="{{ $settings['contact_map_embed_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.6175440626356!2d-73.98822008459392!3d40.74844047932782!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQ0JzU0LjQiTiA3M8KwNTknMDkuNyJX!5e0!3m2!1sen!2sus!4v1606161109923!5m2!1sen!2sus' }}">
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">Social Links</h6>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold"><i class="fa-brands fa-linkedin text-muted me-1"></i> LinkedIn URL</label>
                    <div class="col-sm-9">
                        <input type="url" name="social_linkedin" class="form-control" value="{{ $settings['social_linkedin'] ?? '#' }}">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold"><i class="fa-brands fa-twitter text-muted me-1"></i> Twitter URL</label>
                    <div class="col-sm-9">
                        <input type="url" name="social_twitter" class="form-control" value="{{ $settings['social_twitter'] ?? '#' }}">
                    </div>
                </div>
                <div class="mb-4 row">
                    <label class="col-sm-3 col-form-label fw-semibold"><i class="fa-brands fa-facebook text-muted me-1"></i> Facebook URL</label>
                    <div class="col-sm-9">
                        <input type="url" name="social_facebook" class="form-control" value="{{ $settings['social_facebook'] ?? '#' }}">
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">Footer Content</h6>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Footer About Text</label>
                    <div class="col-sm-9">
                        <textarea name="footer_about_text" class="form-control" rows="3">{{ $settings['footer_about_text'] ?? 'Building the future. Mining excellence. We deliver premium industrial and construction services globally with uncompromising commitment to safety.' }}</textarea>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Footer Copyright</label>
                    <div class="col-sm-9">
                        <input type="text" name="footer_copyright" class="form-control" value="{{ $settings['footer_copyright'] ?? 'Faru Mining & Construction. All Rights Reserved.' }}">
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Privacy Policy URL</label>
                    <div class="col-sm-9">
                        <input type="url" name="footer_privacy_url" class="form-control" value="{{ $settings['footer_privacy_url'] ?? '#' }}">
                    </div>
                </div>
                <div class="mb-4 row">
                    <label class="col-sm-3 col-form-label fw-semibold">Terms of Service URL</label>
                    <div class="col-sm-9">
                        <input type="url" name="footer_terms_url" class="form-control" value="{{ $settings['footer_terms_url'] ?? '#' }}">
                    </div>
                </div>

                <hr>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary fw-bold px-5"><i class="fa-solid fa-save me-2"></i> Save Settings</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card p-4 bg-light border-0">
            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-circle-info text-info me-2"></i> About Settings</h6>
            <p class="text-muted small mb-0">
                These settings control the global information displayed across the website's front-end, such as the footer contact details, navbar brand name, and social media links.
            </p>
        </div>
    </div>
</div>
@endsection
