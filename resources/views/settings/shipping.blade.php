@extends('layouts.admin')
@section('title', 'Shipping Settings')
@section('page-title', 'Settings — Shipping Integration')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear-fill me-2"></i>Settings</div>
            @include('settings.partials.nav')
        </div>
    </div>

    <div class="col-lg-9">
        <form action="{{ route('settings.shipping.update') }}" method="POST">
            @csrf

            <div class="card mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 fw-600"><i class="bi bi-truck text-primary me-2"></i>Enable Shipping Integration</h6>
                        <p class="mb-0 text-muted small">If disabled, the app uses a mock shipping service for development.</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="enabled" value="1"
                               style="width:2.5rem;height:1.25rem;"
                               {{ ($data['enabled'] ?? false) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Provider</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="p-3 border rounded-3 d-flex align-items-center gap-3" style="cursor:pointer;">
                                <input type="radio" name="provider" value="shiprocket"
                                       {{ ($data['provider'] ?? 'mock') === 'shiprocket' ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-600">Shiprocket</div>
                                    <div class="text-muted small">India's leading shipping aggregator</div>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="p-3 border rounded-3 d-flex align-items-center gap-3" style="cursor:pointer;">
                                <input type="radio" name="provider" value="mock"
                                       {{ ($data['provider'] ?? 'mock') === 'mock' ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-600">Mock (Development)</div>
                                    <div class="text-muted small">Simulated shipping for testing</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Shiprocket Credentials</div>
                <div class="card-body">
                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Register at <strong>shiprocket.in</strong> to get API credentials.
                        If credentials are unavailable, set provider to <em>Mock</em> — the app will continue working with simulated shipping data.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Shiprocket Email</label>
                            <input type="email" name="shiprocket_email" class="form-control"
                                   value="{{ $data['shiprocket_email'] ?? '' }}"
                                   placeholder="you@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Password <span class="badge bg-warning-subtle text-warning ms-1">Encrypted</span></label>
                            <div class="input-group">
                                <input type="password" name="shiprocket_password" class="form-control"
                                       placeholder="{{ ($data['shiprocket_password'] ?? '') ? '(saved)' : '••••••••' }}"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleVis(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500 small">API Token (optional) <span class="badge bg-warning-subtle text-warning ms-1">Encrypted</span></label>
                            <div class="input-group">
                                <input type="password" name="shiprocket_token" class="form-control font-monospace"
                                       placeholder="{{ ($data['shiprocket_token'] ?? '') ? '(saved)' : 'eyJ0eXAiOiJKV1Q...' }}"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleVis(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Pre-generated token overrides email/password auth.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-primary" onclick="testConnection()">
                    <span><i class="bi bi-plug me-1"></i>Test Connection</span>
                    <span class="spinner-border spinner-border-sm d-none" id="srSpinner"></span>
                </button>
                <div id="srResult" class="d-none align-items-center"></div>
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
function toggleVis(btn) {
    const i = btn.previousElementSibling;
    const h = i.type === 'password';
    i.type = h ? 'text' : 'password';
    btn.innerHTML = `<i class="bi bi-eye${h ? '-slash' : ''}"></i>`;
}

async function testConnection() {
    const spinner = document.getElementById('srSpinner');
    const result = document.getElementById('srResult');
    spinner.classList.remove('d-none');
    result.classList.add('d-none');
    try {
        const res = await fetch('{{ route("settings.shipping.test") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        });
        const data = await res.json();
        result.classList.remove('d-none');
        result.classList.add('d-flex');
        result.innerHTML = data.success
            ? `<span class="badge bg-success-subtle text-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>${data.message}</span>`
            : `<span class="badge bg-danger-subtle text-danger px-3 py-2"><i class="bi bi-x-circle me-1"></i>${data.message}</span>`;
    } finally { spinner.classList.add('d-none'); }
}
</script>
@endpush
