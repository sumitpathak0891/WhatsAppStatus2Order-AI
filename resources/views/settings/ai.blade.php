@extends('layouts.admin')
@section('title', 'AI Integration')
@section('page-title', 'Settings — AI Integration')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear-fill me-2"></i>Settings</div>
            @include('settings.partials.nav')
        </div>
    </div>

    <div class="col-lg-9">
        <form action="{{ route('settings.ai.update') }}" method="POST" id="aiForm">
            @csrf

            {{-- Enable toggle --}}
            <div class="card mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 fw-600">Enable AI Features</h6>
                        <p class="mb-0 text-muted small">Power product descriptions, tags, pricing and customer conversations.</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="enabled" id="aiEnabled"
                               value="1" style="width:2.5rem;height:1.25rem;"
                               {{ ($data['enabled'] ?? false) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>

            {{-- Provider --}}
            <div class="card mb-4">
                <div class="card-header">AI Provider</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach(['claude' => ['Claude (Anthropic)', 'bi-stars', '#6366f1'], 'openai' => ['OpenAI GPT', 'bi-chat-dots', '#10b981'], 'gemini' => ['Google Gemini', 'bi-google', '#f59e0b']] as $val => [$label, $icon, $color])
                        <div class="col-md-4">
                            <label class="provider-card {{ ($data['provider'] ?? 'claude') === $val ? 'selected' : '' }}" style="cursor:pointer;display:block;">
                                <input type="radio" name="provider" value="{{ $val }}"
                                       {{ ($data['provider'] ?? 'claude') === $val ? 'checked' : '' }}
                                       class="d-none" onchange="this.closest('form').querySelectorAll('.provider-card').forEach(c=>c.classList.remove('selected')); this.closest('.provider-card').classList.add('selected');">
                                <div class="border rounded-3 p-3 text-center provider-inner"
                                     style="{{ ($data['provider'] ?? 'claude') === $val ? 'border-color:#6366f1!important;background:#eef2ff;' : '' }}">
                                    <i class="bi {{ $icon }} fs-3 mb-2 d-block" style="color:{{ $color }};"></i>
                                    <div class="fw-600 small">{{ $label }}</div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- API Keys --}}
            <div class="card mb-4">
                <div class="card-header">API Keys <span class="badge bg-warning-subtle text-warning ms-2">Stored Encrypted</span></div>
                <div class="card-body">
                    <div class="row g-3">

                        {{-- Claude --}}
                        <div class="col-12">
                            <label class="form-label fw-500 small">Claude API Key</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>
                                <input type="password" name="claude_api_key" class="form-control font-monospace"
                                       placeholder="{{ $masked['claude_api_key'] ?: 'sk-ant-api03-...' }}"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleVis(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if($masked['claude_api_key'])
                            <div class="form-text text-success"><i class="bi bi-shield-check me-1"></i>Key saved: <code>{{ $masked['claude_api_key'] }}</code></div>
                            @else
                            <div class="form-text">Get your key from <a href="https://console.anthropic.com" target="_blank">console.anthropic.com</a></div>
                            @endif
                        </div>

                        {{-- OpenAI --}}
                        <div class="col-12">
                            <label class="form-label fw-500 small">OpenAI API Key</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>
                                <input type="password" name="openai_api_key" class="form-control font-monospace"
                                       placeholder="{{ $masked['openai_api_key'] ?: 'sk-...' }}"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleVis(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if($masked['openai_api_key'])
                            <div class="form-text text-success"><i class="bi bi-shield-check me-1"></i>Key saved: <code>{{ $masked['openai_api_key'] }}</code></div>
                            @endif
                        </div>

                        {{-- Gemini --}}
                        <div class="col-12">
                            <label class="form-label fw-500 small">Gemini API Key</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key text-muted"></i></span>
                                <input type="password" name="gemini_api_key" class="form-control font-monospace"
                                       placeholder="{{ $masked['gemini_api_key'] ?: 'AIza...' }}"
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" onclick="toggleVis(this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if($masked['gemini_api_key'])
                            <div class="form-text text-success"><i class="bi bi-shield-check me-1"></i>Key saved: <code>{{ $masked['gemini_api_key'] }}</code></div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            {{-- Model settings --}}
            <div class="card mb-4">
                <div class="card-header">Model Settings</div>
                <div class="card-body row g-3">
                    <div class="col-md-7">
                        <label class="form-label fw-500 small">Model ID</label>
                        <input type="text" name="model" class="form-control font-monospace"
                               value="{{ $data['model'] ?? 'claude-sonnet-4-6' }}"
                               placeholder="claude-sonnet-4-6">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-500 small">Max Tokens</label>
                        <input type="number" name="max_tokens" class="form-control"
                               value="{{ $data['max_tokens'] ?? 2048 }}" min="256" max="8192">
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-primary" id="testAiBtn" onclick="testConnection()">
                    <span class="btn-label"><i class="bi bi-plug me-2"></i>Test Connection</span>
                    <span class="spinner-border spinner-border-sm d-none" id="aiSpinner"></span>
                </button>
                <div id="testResult" class="d-none align-items-center gap-2"></div>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-2"></i>Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.provider-card.selected .provider-inner { border-color: #6366f1 !important; background: #eef2ff; }
</style>
@endpush

@push('scripts')
<script>
function toggleVis(btn) {
    const input = btn.previousElementSibling;
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.innerHTML = `<i class="bi bi-eye${isHidden ? '-slash' : ''}"></i>`;
}

async function testConnection() {
    const btn = document.getElementById('testAiBtn');
    const spinner = document.getElementById('aiSpinner');
    const resultDiv = document.getElementById('testResult');

    btn.disabled = true;
    spinner.classList.remove('d-none');
    resultDiv.classList.add('d-none');

    try {
        const res = await fetch('{{ route("settings.ai.test") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        });
        const data = await res.json();

        resultDiv.classList.remove('d-none');
        resultDiv.classList.add('d-flex');
        resultDiv.innerHTML = data.success
            ? `<span class="badge bg-success-subtle text-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>${data.message}</span>`
            : `<span class="badge bg-danger-subtle text-danger px-3 py-2"><i class="bi bi-x-circle me-1"></i>${data.message}</span>`;
    } catch (e) {
        resultDiv.classList.remove('d-none');
        resultDiv.innerHTML = `<span class="badge bg-danger-subtle text-danger px-3 py-2">Request failed</span>`;
    } finally {
        btn.disabled = false;
        spinner.classList.add('d-none');
    }
}
</script>
@endpush
