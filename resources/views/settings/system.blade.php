@extends('layouts.admin')
@section('title', 'System Information')
@section('page-title', 'Settings — System Information')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-header"><i class="bi bi-gear-fill me-2"></i>Settings</div>
            @include('settings.partials.nav')
        </div>
    </div>

    <div class="col-lg-9">

        <div class="row g-4 mb-4">

            @php
            $infoBadges = [
                ['label' => 'Laravel', 'value' => $info['laravel_version'], 'icon' => 'bi-code-slash', 'color' => '#ef4444'],
                ['label' => 'PHP', 'value' => $info['php_version'], 'icon' => 'bi-filetype-php', 'color' => '#6366f1'],
                ['label' => 'MySQL', 'value' => $info['mysql_version'], 'icon' => 'bi-database', 'color' => '#0ea5e9'],
                ['label' => 'Environment', 'value' => strtoupper($info['app_env']), 'icon' => 'bi-gear', 'color' => '#f59e0b'],
            ];
            @endphp

            @foreach($infoBadges as $badge)
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card text-center">
                    <div class="stat-icon mx-auto mb-2" style="background:{{ $badge['color'] }}22;color:{{ $badge['color'] }};width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">
                        <i class="bi {{ $badge['icon'] }}"></i>
                    </div>
                    <div class="stat-value" style="font-size:1.1rem;">{{ $badge['value'] }}</div>
                    <div class="stat-label">{{ $badge['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-server me-2"></i>Application Details</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <tbody>
                        @php
                        $rows = [
                            ['Debug Mode', $info['app_debug'] ? '<span class="badge bg-danger">ON</span>' : '<span class="badge bg-success">OFF</span>'],
                            ['Timezone', $info['timezone']],
                            ['Queue Driver', ucfirst($info['queue_driver'])],
                            ['Cache Driver', ucfirst($info['cache_driver'])],
                            ['Session Driver', ucfirst($info['session_driver'])],
                            ['Mail Driver', ucfirst($info['mail_driver'])],
                            ['Storage Used', $info['storage_usage']],
                            ['Disk Free Space', $info['disk_free']],
                        ];
                        @endphp
                        @foreach($rows as $row)
                        <tr>
                            <td class="ps-4 text-muted fw-500" style="width:220px;font-size:.85rem;">{{ $row[0] }}</td>
                            <td>{!! $row[1] !!}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-puzzle me-2"></i>Integration Status</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Integration</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $integrations = [
                            ['Claude AI',   'settings.ai',       route('settings.ai')],
                            ['WhatsApp',    'settings.whatsapp', route('settings.whatsapp')],
                            ['Google',      'settings.google',   route('settings.google')],
                            ['n8n',         'settings.n8n',      route('settings.n8n')],
                            ['Shiprocket',  'settings.shipping', route('settings.shipping')],
                        ];
                        @endphp
                        @foreach($integrations as [$name, $routeName, $link])
                        <tr>
                            <td class="ps-4 fw-500">{{ $name }}</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">Not Checked</span>
                            </td>
                            <td>
                                <a href="{{ $link }}" class="btn btn-sm btn-outline-primary">Configure</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-lightning me-2"></i>Quick Maintenance</div>
            <div class="card-body d-flex flex-wrap gap-2">
                <button class="btn btn-outline-secondary" onclick="artisanAction('cache:clear')">
                    <i class="bi bi-trash me-1"></i>Clear Cache
                </button>
                <button class="btn btn-outline-secondary" onclick="artisanAction('view:clear')">
                    <i class="bi bi-eye-slash me-1"></i>Clear Views
                </button>
                <button class="btn btn-outline-secondary" onclick="artisanAction('config:clear')">
                    <i class="bi bi-sliders me-1"></i>Clear Config
                </button>
                <button class="btn btn-outline-secondary" onclick="artisanAction('route:clear')">
                    <i class="bi bi-signpost me-1"></i>Clear Routes
                </button>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
async function artisanAction(cmd) {
    try {
        const res = await fetch(`/settings/system/artisan?cmd=${cmd}`, {
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        });
        const data = await res.json();
        showToast(data.message ?? 'Done!', data.success ? 'success' : 'error');
    } catch (e) {
        showToast('Request failed', 'error');
    }
}
</script>
@endpush
