{{-- Settings sub-navigation --}}
<div class="list-group list-group-flush border-0">

    @php
    $links = [
        ['route' => 'settings.general',  'icon' => 'bi-sliders',       'label' => 'General',          'desc' => 'Business info & logo'],
        ['route' => 'settings.ai',       'icon' => 'bi-robot',          'label' => 'AI Integration',   'desc' => 'Claude, OpenAI, Gemini'],
        ['route' => 'settings.whatsapp', 'icon' => 'bi-whatsapp',       'label' => 'WhatsApp',         'desc' => 'Meta Cloud API'],
        ['route' => 'settings.google',   'icon' => 'bi-google',         'label' => 'Google',           'desc' => 'OAuth & Sheets'],
        ['route' => 'settings.n8n',      'icon' => 'bi-diagram-3-fill', 'label' => 'n8n',              'desc' => 'Automation webhooks'],
        ['route' => 'settings.shipping', 'icon' => 'bi-truck',          'label' => 'Shipping',         'desc' => 'Shiprocket integration'],
        ['route' => 'settings.system',   'icon' => 'bi-info-circle',    'label' => 'System Info',      'desc' => 'Server & app details'],
    ];
    @endphp

    @foreach($links as $link)
    <a href="{{ route($link['route']) }}"
       class="list-group-item list-group-item-action border-0 d-flex align-items-center gap-3 py-3 px-4 {{ request()->routeIs($link['route']) ? 'active' : '' }}"
       style="{{ request()->routeIs($link['route']) ? 'background:#eef2ff;color:#6366f1;border-right:3px solid #6366f1;' : 'color:#374151;' }}">
        <div style="width:36px;height:36px;border-radius:8px;background:{{ request()->routeIs($link['route']) ? '#6366f1' : '#f3f4f6' }};display:flex;align-items:center;justify-content:center;font-size:.95rem;color:{{ request()->routeIs($link['route']) ? '#fff' : '#6b7280' }};flex-shrink:0;">
            <i class="bi {{ $link['icon'] }}"></i>
        </div>
        <div>
            <div style="font-size:.875rem;font-weight:600;">{{ $link['label'] }}</div>
            <div style="font-size:.72rem;color:#9ca3af;">{{ $link['desc'] }}</div>
        </div>
        @if(request()->routeIs($link['route']))
        <i class="bi bi-chevron-right ms-auto small" style="color:#6366f1;"></i>
        @endif
    </a>
    @endforeach

</div>
