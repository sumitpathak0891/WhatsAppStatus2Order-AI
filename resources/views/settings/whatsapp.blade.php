@extends('layouts.admin')
@section('title', 'WhatsApp Settings')
@section('page-title', 'Settings — WhatsApp Integration')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear-fill me-2"></i>Settings</div>
            @include('settings.partials.nav')
        </div>
    </div>

    <div class="col-lg-9">
        <form action="{{ route('settings.whatsapp.update') }}" method="POST" id="waForm">
            @csrf

            <div class="card mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 fw-600"><i class="bi bi-whatsapp text-success me-2"></i>Enable WhatsApp Automation</h6>
                        <p class="mb-0 text-muted small">Receive orders and answer FAQs automatically via WhatsApp.</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="enabled" value="1"
                               style="width:2.5rem;height:1.25rem;"
                               {{ ($data['enabled'] ?? false) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>

            {{-- Credentials --}}
            <div class="card mb-4">
                <div class="card-header">Meta Cloud API Credentials</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">WhatsApp Business Number</label>
                            <div class="input-group">
                                <span class="input-group-text">+</span>
                                <input type="text" name="business_number" class="form-control"
                                       value="{{ $data['business_number'] ?? '' }}" placeholder="91 99999 99999">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Phone Number ID</label>
                            <input type="text" name="phone_number_id" class="form-control font-monospace"
                                   value="{{ $data['phone_number_id'] ?? '' }}" placeholder="123456789012345">
                            <div class="form-text">From Meta Developer Console → WhatsApp → API Setup</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500 small">
                                Access Token
                                <span class="badge bg-warning-subtle text-warning ms-1">Encrypted</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key text-muted"></i></span>
                                <input type="password" name="access_token" class="form-control font-monospace"
                                       placeholder="{{ ($data['access_token'] ?? '') ? 'EAAx... (saved)' : 'EAAx...' }}"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleVis(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Webhook --}}
            <div class="card mb-4">
                <div class="card-header">Webhook Configuration</div>
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label fw-500 small">Webhook URL <span class="badge bg-secondary-subtle text-secondary ms-1">Read-only</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace bg-light" readonly
                                       value="{{ $webhookUrl }}" id="webhookUrl">
                                <button class="btn btn-outline-secondary" type="button"
                                        onclick="navigator.clipboard.writeText(document.getElementById('webhookUrl').value); showToast('Webhook URL copied!', 'success');">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                            <div class="form-text">Paste this URL in Meta Developer Console → WhatsApp → Configuration → Webhook URL</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Verify Token</label>
                            <input type="text" name="verify_token" class="form-control font-monospace"
                                   value="{{ $data['verify_token'] ?? '' }}"
                                   placeholder="your_verify_token">
                            <div class="form-text">Copy this to Meta's "Verify Token" field</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Webhook Secret <span class="badge bg-warning-subtle text-warning ms-1">Encrypted</span></label>
                            <div class="input-group">
                                <input type="password" name="webhook_secret" class="form-control font-monospace"
                                       placeholder="{{ ($data['webhook_secret'] ?? '') ? '(saved)' : 'Optional secret' }}"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleVis(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Setup instructions --}}
                    <div class="alert alert-info mt-3 mb-0 small">
                        <strong><i class="bi bi-info-circle me-1"></i>Meta Cloud API Setup:</strong>
                        <ol class="mb-0 mt-1 ps-3">
                            <li>Go to <strong>developers.facebook.com</strong> → My Apps → Your App</li>
                            <li>Navigate to <strong>WhatsApp → API Setup</strong></li>
                            <li>Copy <em>Phone Number ID</em> and <em>Temporary Access Token</em></li>
                            <li>Go to <strong>Configuration</strong> → paste the Webhook URL above</li>
                            <li>Enter the same Verify Token and click <strong>Verify and Save</strong></li>
                            <li>Subscribe to <em>messages</em> webhook field</li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-success" onclick="testConnection('wa')">
                    <span id="waLabel"><i class="bi bi-plug me-1"></i>Test Connection</span>
                    <span class="spinner-border spinner-border-sm d-none" id="waSpinner"></span>
                </button>
                <div id="waResult" class="d-none align-items-center"></div>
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
    const input = btn.previousElementSibling;
    const h = input.type === 'password';
    input.type = h ? 'text' : 'password';
    btn.innerHTML = `<i class="bi bi-eye${h ? '-slash' : ''}"></i>`;
}

async function testConnection(type) {
    const spinner = document.getElementById(type + 'Spinner');
    const result = document.getElementById(type + 'Result');
    spinner.classList.remove('d-none');
    result.classList.add('d-none');

    try {
        const res = await fetch('{{ route("settings.whatsapp.test") }}', {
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
