@extends('layouts.admin')
@section('title', 'n8n Settings')
@section('page-title', 'Settings — n8n Integration')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear-fill me-2"></i>Settings</div>
            @include('settings.partials.nav')
        </div>
    </div>

    <div class="col-lg-9">
        <form action="{{ route('settings.n8n.update') }}" method="POST">
            @csrf

            <div class="card mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 fw-600"><i class="bi bi-diagram-3-fill text-primary me-2"></i>Enable n8n Automation</h6>
                        <p class="mb-0 text-muted small">Trigger n8n workflows on order events, product publish, and weekly reports.</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="enabled" value="1"
                               style="width:2.5rem;height:1.25rem;"
                               {{ ($data['enabled'] ?? false) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">n8n Instance Details</div>
                <div class="card-body">
                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Run n8n locally with <code>npx n8n</code> or self-host at <strong>n8n.io</strong>.
                        The default local URL is <code>http://localhost:5678</code>.
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-500 small">n8n Base URL</label>
                            <input type="url" name="base_url" class="form-control font-monospace"
                                   value="{{ $data['base_url'] ?? '' }}"
                                   placeholder="http://localhost:5678">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500 small">Default Workflow Name</label>
                            <input type="text" name="workflow_name" class="form-control"
                                   value="{{ $data['workflow_name'] ?? 'WS2O Main Workflow' }}"
                                   placeholder="WS2O Main Workflow">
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
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-download me-2"></i>Automation Templates</div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Download ready-made n8n workflow JSON files to import into your n8n instance.</p>
                    <a href="{{ route('automation.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-diagram-3 me-2"></i>View & Download Workflows
                    </a>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-primary" onclick="testConnection()">
                    <span><i class="bi bi-plug me-1"></i>Test Connection</span>
                    <span class="spinner-border spinner-border-sm d-none" id="n8nSpinner"></span>
                </button>
                <div id="n8nResult" class="d-none align-items-center"></div>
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
    const spinner = document.getElementById('n8nSpinner');
    const result = document.getElementById('n8nResult');
    spinner.classList.remove('d-none');
    result.classList.add('d-none');
    try {
        const res = await fetch('{{ route("settings.n8n.test") }}', {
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
