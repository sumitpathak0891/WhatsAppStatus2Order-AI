@extends('layouts.admin')
@section('title', 'Google Settings')
@section('page-title', 'Settings — Google Integration')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear-fill me-2"></i>Settings</div>
            @include('settings.partials.nav')
        </div>
    </div>

    <div class="col-lg-9">
        <form action="{{ route('settings.google.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center justify-content-between border rounded-3 p-3">
                                <div>
                                    <div class="fw-600 small"><i class="bi bi-google text-primary me-2"></i>Google Login (OAuth)</div>
                                    <div class="text-muted" style="font-size:.75rem;">Allow sellers to sign in with Google</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="enable_login" value="1"
                                           style="width:2.25rem;height:1.1rem;"
                                           {{ ($data['enable_login'] ?? false) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center justify-content-between border rounded-3 p-3">
                                <div>
                                    <div class="fw-600 small"><i class="bi bi-table text-success me-2"></i>Google Sheets Sync</div>
                                    <div class="text-muted" style="font-size:.75rem;">Auto-sync orders to Google Sheets</div>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="enable_sheets" value="1"
                                           style="width:2.25rem;height:1.1rem;"
                                           {{ ($data['enable_sheets'] ?? false) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">OAuth 2.0 Credentials <span class="badge bg-warning-subtle text-warning ms-2">Encrypted</span></div>
                <div class="card-body">
                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Get credentials from <strong>console.cloud.google.com</strong> → APIs & Services → Credentials → OAuth 2.0 Client ID.
                        Add <code>{{ url('/auth/google/callback') }}</code> as an authorised redirect URI.
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-500 small">Client ID</label>
                            <input type="text" name="client_id" class="form-control font-monospace"
                                   placeholder="{{ ($data['client_id'] ?? '') ? '(saved — update to change)' : '123456789-abc...apps.googleusercontent.com' }}"
                                   value="">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500 small">Client Secret</label>
                            <div class="input-group">
                                <input type="password" name="client_secret" class="form-control font-monospace"
                                       placeholder="{{ ($data['client_secret'] ?? '') ? '(saved — update to change)' : 'GOCSPX-...' }}"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleVis(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Google Sheets Configuration</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-500 small">Spreadsheet ID</label>
                            <input type="text" name="sheet_id" class="form-control font-monospace"
                                   value="{{ $data['sheet_id'] ?? '' }}"
                                   placeholder="1BxiMVs0XRA5nFMdKvBdBZjgmUUqptlbs74OgVE2upms">
                            <div class="form-text">Found in the Google Sheets URL: docs.google.com/spreadsheets/d/<strong>[ID]</strong>/edit</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-500 small">Service Account JSON</label>
                            @if($hasServiceAccount)
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-success-subtle text-success px-3 py-2">
                                    <i class="bi bi-shield-check me-1"></i>Service Account JSON uploaded
                                </span>
                            </div>
                            @endif
                            <input type="file" name="service_account" class="form-control" accept=".json">
                            <div class="form-text">
                                Upload the JSON key file from your Google Service Account.
                                Stored securely in <code>storage/app/google/</code>. Never expose this file publicly.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-primary" onclick="testConnection()">
                    <span id="gLabel"><i class="bi bi-plug me-1"></i>Test Connection</span>
                    <span class="spinner-border spinner-border-sm d-none" id="gSpinner"></span>
                </button>
                <div id="gResult" class="d-none align-items-center"></div>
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
    const spinner = document.getElementById('gSpinner');
    const result = document.getElementById('gResult');
    spinner.classList.remove('d-none');
    result.classList.add('d-none');
    try {
        const res = await fetch('{{ route("settings.google.test") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        });
        const data = await res.json();
        result.classList.remove('d-none');
        result.classList.add('d-flex');
        result.innerHTML = data.success
            ? `<span class="badge bg-success-subtle text-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>${data.message}</span>`
            : `<span class="badge bg-danger-subtle text-danger px-3 py-2"><i class="bi bi-x-circle me-1"></i>${data.message}</span>`;
    } finally {
        spinner.classList.add('d-none');
    }
}
</script>
@endpush
