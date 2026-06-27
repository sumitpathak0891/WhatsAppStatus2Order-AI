@extends('layouts.admin')
@section('title', 'Automation Templates')
@section('page-title', 'n8n Automation Templates')

@push('styles')
<style>
.workflow-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0,0,0,.07);
    transition: transform .15s, box-shadow .15s;
    overflow: hidden;
}
.workflow-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0,0,0,.1);
}
.workflow-card .card-accent {
    height: 4px;
}
.workflow-card .wf-icon {
    width: 52px; height: 52px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
}
.tag { display: inline-block; padding: .15rem .5rem; border-radius: 4px; font-size: .68rem; font-weight: 500; background: #f3f4f6; color: #6b7280; margin: .15rem .1rem; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-1 fw-700">n8n Workflow Templates</h5>
        <p class="text-muted mb-0 small">Import these workflows into your n8n instance to automate your WhatsApp order pipeline.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('settings.n8n') }}" class="btn btn-outline-primary">
            <i class="bi bi-gear me-1"></i>n8n Settings
        </a>
    </div>
</div>

{{-- Setup guide --}}
<div class="alert alert-info d-flex gap-3 mb-4">
    <i class="bi bi-diagram-3-fill fs-4 flex-shrink-0 mt-1"></i>
    <div>
        <strong>How to use these workflows:</strong>
        <ol class="mb-0 mt-1 small ps-3">
            <li>Install n8n: <code>npm install -g n8n && npx n8n</code></li>
            <li>Open <code>http://localhost:5678</code> and create an account</li>
            <li>Click <strong>Import from File</strong> and upload any workflow JSON below</li>
            <li>Configure your credentials (WhatsApp token, Google Sheets key, etc.) inside n8n</li>
            <li>Activate the workflow — it will now trigger on your webhooks</li>
        </ol>
    </div>
</div>

{{-- Workflow cards --}}
<div class="row g-4">
    @foreach($workflows as $wf)
    <div class="col-lg-6 col-xl-4">
        <div class="workflow-card card h-100">
            <div class="card-accent" style="background: {{ $wf['color'] }};"></div>
            <div class="card-body">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="wf-icon flex-shrink-0" style="background: {{ $wf['color'] }}22; color: {{ $wf['color'] }};">
                        <i class="bi {{ $wf['icon'] }}"></i>
                    </div>
                    <div>
                        <h6 class="fw-700 mb-0">{{ $wf['name'] }}</h6>
                        <small class="text-muted">v{{ $wf['version'] }}</small>
                    </div>
                </div>
                <p class="text-muted small mb-3">{{ $wf['description'] }}</p>
                <div class="mb-3">
                    @foreach($wf['tags'] as $tag)
                    <span class="tag">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
            <div class="card-footer bg-transparent border-top-0 d-flex gap-2 pb-3 px-3">
                <a href="{{ route('automation.download', $wf['id']) }}"
                   class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-download me-1"></i>Download JSON
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm"
                        onclick="previewWorkflow('{{ $wf['id'] }}', '{{ $wf['name'] }}')">
                    <i class="bi bi-eye me-1"></i>Preview
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Future: Generate with AI --}}
<div class="card mt-4" style="border: 2px dashed #e5e7eb; box-shadow: none;">
    <div class="card-body text-center py-4">
        <div style="width:56px;height:56px;background:#eef2ff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin:0 auto 1rem;">
            <i class="bi bi-magic" style="color:#6366f1;"></i>
        </div>
        <h6 class="fw-700 mb-1">Generate Custom Workflow with AI</h6>
        <p class="text-muted small mb-3">Describe what you want to automate and AI will generate the n8n workflow JSON for you.</p>
        <button class="btn btn-outline-primary" disabled>
            <i class="bi bi-stars me-2"></i>Coming Soon — AI Workflow Generator
        </button>
    </div>
</div>

{{-- Preview Modal --}}
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-700" id="previewTitle">Workflow Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-center py-4" id="previewLoader">
                    <div class="spinner-border text-primary"></div>
                </div>
                <pre id="previewContent" class="d-none bg-dark text-success p-3 rounded-3" style="font-size:.78rem;max-height:600px;overflow-y:auto;"></pre>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a id="modalDownloadBtn" href="#" class="btn btn-primary">
                    <i class="bi bi-download me-1"></i>Download
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const modal = new bootstrap.Modal(document.getElementById('previewModal'));

async function previewWorkflow(id, name) {
    document.getElementById('previewTitle').textContent = name + ' — Workflow JSON';
    document.getElementById('previewLoader').classList.remove('d-none');
    document.getElementById('previewContent').classList.add('d-none');
    document.getElementById('modalDownloadBtn').href = `/automation/${id}/download`;
    modal.show();

    try {
        const res = await fetch(`/automation/${id}/preview`, {
            headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        document.getElementById('previewLoader').classList.add('d-none');
        const pre = document.getElementById('previewContent');
        pre.textContent = JSON.stringify(data, null, 2);
        pre.classList.remove('d-none');
    } catch (e) {
        document.getElementById('previewLoader').innerHTML = '<div class="text-danger">Failed to load preview.</div>';
    }
}
</script>
@endpush
