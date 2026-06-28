@extends('layouts.admin')
@section('title', 'General Settings')
@section('page-title', 'Settings — General')

@section('content')
<div class="row g-4">

    {{-- Sidebar nav --}}
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear-fill me-2"></i>Settings</div>
            @include('settings.partials.nav')
        </div>
    </div>

    {{-- Form --}}
    <div class="col-lg-9">
        <form action="{{ route('settings.general.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-4">
                <div class="card-header">Business Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Business Name</label>
                            <input type="text" name="business_name" class="form-control"
                                   value="{{ $data['business_name'] ?? '' }}" placeholder="My WhatsApp Shop">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">GST Number</label>
                            <input type="text" name="gst_number" class="form-control"
                                   value="{{ $data['gst_number'] ?? '' }}" placeholder="27AAAAA0000A1Z5">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Business Phone</label>
                            <input type="text" name="business_phone" class="form-control"
                                   value="{{ $data['business_phone'] ?? '' }}" placeholder="+91 99999 99999">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Business Email</label>
                            <input type="email" name="business_email" class="form-control"
                                   value="{{ $data['business_email'] ?? '' }}" placeholder="you@business.com">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500 small">Business Address</label>
                            <textarea name="business_address" class="form-control" rows="2"
                                      placeholder="Full address...">{{ $data['business_address'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Logo</div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-4">
                        @if(!empty($data['logo']))
                        <img src="{{ asset('storage/' . $data['logo']) }}" alt="Logo"
                             style="width:80px;height:80px;object-fit:contain;border:1px solid #e5e7eb;border-radius:8px;padding:4px;">
                        @else
                        <div style="width:80px;height:80px;background:#f3f4f6;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-image text-muted fs-3"></i>
                        </div>
                        @endif
                        <div>
                            <input type="file" name="logo" class="form-control" accept="image/*" style="max-width:280px;"
                                   onchange="previewLogo(this)">
                            <div class="form-text">PNG, JPG or WebP. Max 2 MB.</div>
                        </div>
                    </div>
                    <img id="logoPreview" class="mt-3 d-none" style="max-height:80px;border-radius:8px;" alt="Preview">
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Localisation</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Currency</label>
                            <select name="currency" class="form-select">
                                <option value="INR" {{ ($data['currency'] ?? 'INR') === 'INR' ? 'selected' : '' }}>INR — Indian Rupee (₹)</option>
                                <option value="USD" {{ ($data['currency'] ?? '') === 'USD' ? 'selected' : '' }}>USD — US Dollar ($)</option>
                                <option value="EUR" {{ ($data['currency'] ?? '') === 'EUR' ? 'selected' : '' }}>EUR — Euro (€)</option>
                                <option value="GBP" {{ ($data['currency'] ?? '') === 'GBP' ? 'selected' : '' }}>GBP — British Pound (£)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Timezone</label>
                            <select name="timezone" class="form-select">
                                <option value="Asia/Kolkata" {{ ($data['timezone'] ?? 'Asia/Kolkata') === 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST, +5:30)</option>
                                <option value="UTC" {{ ($data['timezone'] ?? '') === 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="America/New_York" {{ ($data['timezone'] ?? '') === 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-2"></i>Save Changes
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.getElementById('logoPreview');
            img.src = e.target.result;
            img.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
