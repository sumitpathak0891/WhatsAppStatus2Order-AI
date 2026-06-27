@extends('layouts.admin')
@section('title', 'Dealers')
@section('page-title', 'Dealers')

@section('content')

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-shop-window me-2 text-secondary"></i>Dealers
            <span class="badge bg-light text-dark ms-1">{{ $dealers->total() }}</span>
        </span>
        <a href="{{ route('dealers.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Add Dealer
        </a>
    </div>

    {{-- Search --}}
    <div class="card-body border-bottom py-3">
        <form method="GET" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0" placeholder="Search by name, phone or city…">
            </div>
            <button type="submit" class="btn btn-primary px-4">Search</button>
            @if(request('q'))<a href="{{ route('dealers.index') }}" class="btn btn-light">Clear</a>@endif
        </form>
    </div>

    <div class="card-body p-0">
        @if($dealers->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-shop fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-3">No dealers yet. Add your first dealer to assign orders.</p>
            <a href="{{ route('dealers.create') }}" class="btn btn-primary btn-sm">Add Dealer</a>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Dealer</th>
                        <th>Phone</th>
                        <th>City / State</th>
                        <th>GST</th>
                        <th>Total Orders</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dealers as $dealer)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-600">{{ $dealer->name }}</div>
                            @if($dealer->email)<div class="text-muted" style="font-size:.75rem;">{{ $dealer->email }}</div>@endif
                        </td>
                        <td>{{ $dealer->phone }}</td>
                        <td class="text-muted">{{ implode(', ', array_filter([$dealer->city, $dealer->state])) ?: '—' }}</td>
                        <td class="text-muted small">{{ $dealer->gst_number ?? '—' }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary">{{ $dealer->total_orders ?? 0 }}</span>
                        </td>
                        <td>
                            <div class="form-check form-switch mb-0" title="{{ $dealer->is_active ? 'Active' : 'Inactive' }}">
                                <input class="form-check-input" type="checkbox" id="active_{{ $dealer->id }}"
                                       {{ $dealer->is_active ? 'checked' : '' }}
                                       onchange="toggleActive({{ $dealer->id }}, this)">
                            </div>
                        </td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('dealers.show', $dealer) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('dealers.edit', $dealer) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('dealers.destroy', $dealer) }}" id="del_{{ $dealer->id }}">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmDelete('del_{{ $dealer->id }}','Delete {{ $dealer->name }}?','All dealer data will be removed.')"
                                        class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $dealers->links() }}</div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
async function toggleActive(id, checkbox) {
    const res  = await fetch(`/dealers/${id}/toggle-active`, {
        method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    });
    const json = await res.json();
    if (json.success) {
        showToast(`Dealer marked ${json.label}.`, 'success');
    } else {
        checkbox.checked = !checkbox.checked;
        showToast('Failed to update.', 'error');
    }
}
</script>
@endpush
