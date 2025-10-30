@extends('edcpanel.layouts.edc')

@php
// Helper functions
if (!function_exists('edcliveFormatBytes')) {
    function edcliveFormatBytes($bytes, $decimals = 2) {
        if ($bytes <= 0) return '0 Bytes';
        $k = 1024; $dm = $decimals < 0 ? 0 : $decimals; $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes, $k));
        return round($bytes / ($k ** $i), $dm) . ' ' . $sizes[$i];
    }
}
if (!function_exists('edcliveFormatSeconds')) {
    function edcliveFormatSeconds($seconds) {
        if ($seconds <= 0) return '0s';
        $s = intval($seconds); $m = floor($s / 60); $s = $s % 60; $h = floor($m / 60); $m = $m % 60;
        $d = floor($h / 24); $h = $h % 24; $parts = [];
        if ($d > 0) $parts[] = "{$d}d"; if ($h > 0) $parts[] = "{$h}h";
        if ($m > 0) $parts[] = "{$m}m"; if ($s > 0 || empty($parts)) $parts[] = "{$s}s";
        return implode(' ', $parts);
    }
}
@endphp

@section('title', 'Router List - EDC')
@section('breadcrumb', 'Routers')

@section('content')
    <div class="card">
        {{-- Filter Section --}}
        <div class="filters-grid">
            <div class="filter-group">
                <select id="ministryFilter">
                    <option value="">Select Ministry</option>
                    @foreach($ministries as $ministry)
                        <option value="{{ $ministry->id }}" @selected(request('ministry') == $ministry->id)>
                            {{ $ministry->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group"><select id="managerFilter"><option value="">Select Manager</option>@foreach($managers as $manager)<option value="{{ $manager->id }}" @selected(request('manager') == $manager->id)>{{ $manager->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="statusFilter"><option value="">Select Status</option><option value="online" @selected(request('status') == 'online')>Online</option><option value="offline" @selected(request('status') == 'offline')>Offline</option></select></div>
            <div class="filter-group"><select id="divisionFilter"><option value="">Select Division</option>@foreach($divisions as $d)<option value="{{ $d->name }}" @selected(request('division') == $d->name)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="districtFilter"><option value="">Select District</option>@foreach($districts as $d)<option value="{{ $d->name }}" @selected(request('district') == $d->name)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="upazilaFilter"><option value="">Select Upazila</option>@foreach($upazilas as $u)<option value="{{ $u->name }}" @selected(request('upazila') == $u->name)>{{ $u->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="unionFilter"><option value="">Select Union</option>@foreach($unions as $u)<option value="{{ $u->name }}" @selected(request('union') == $u->name)>{{ $u->name }}</option>@endforeach</select></div>
        </div>
    </div>

    <div class="card">
        <div class="table-controls">
            <div class="table-controls-left">
                <a href="#" class="btn btn-secondary">Export</a>
                <select id="perPageFilter" aria-label="Rows per page">
                    <option value="10" @selected(request('per_page', 10) == 10)>10</option>
                    <option value="25" @selected(request('per_page', 25) == 25)>25</option>
                    <option value="50" @selected(request('per_page', 50) == 50)>50</option>
                </select>
                <a class="btn btn-primary" href="{{ route('edc.institutions.create') }}">+ Add Institution</a>
            </div>
            <div class="table-controls-right">
                <form method="GET" action="{{ route('edc.routers.index') }}" style="display:flex;gap:10px;align-items:center">
                    @foreach(request()->except(['q', 'page']) as $key => $value)
                        @if($value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
                    @endforeach
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." />
                    <a href="{{ route('edc.routers.index') }}" class="btn btn-secondary">Clear</a>
                </form>
            </div>
        </div>

        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>SL</th>
                    <th>EDC Sl. No</th>
                    <th>Name</th>
                    <th>MAC<br>Address</th>
                    <th>IP<br>Address</th>
                    <th>Router Model</th>
                    <th>Status</th>
                    <th>Uptime</th>
                    <th>Upload</th>
                    <th>Download</th>
                    <th>Online<br>Users</th>
                    <th>Activation<br>Date</th>
                    <th>Actions</th>
                </tr>
                </thead>
            <tbody>
    @forelse($routers as $router)
        <tr>
            <td>{{ ($routers->currentPage() - 1) * $routers->perPage() + $loop->iteration }}</td>
            <td>{{ $router->edc_book_sl_no ?? 'N/A' }}</td>
            <td>{{ $router->institution_name ?? 'N/A' }}</td>
            <td>{{ $router->mac_address ?? 'N/A' }}</td>
            <td>{{ $router->ipv4_address ?? 'N/A' }}</td>
            <td>{{ $router->acs_product_class }} ({{ $router->router_model }})</td>
            <td>
                @php
                    // Use the most recent status from today's telemetry if available
                    $status = $router->latestTelemetryToday?->status ?? $router->tr069_status;
                    $badgeClass = match($status) {
                        'online' => 'active',
                        'offline' => 'inactive',
                        default => 'pending',
                    };
                @endphp
                <span class="status-badge-text {{ $badgeClass }}">{{ ucfirst($status) }}</span>
            </td>
            <td>{{ edcliveFormatSeconds($router->latestTelemetryToday->uptime_seconds ?? 0) }}</td>
            <td>{{ edcliveFormatBytes($router->dailyUpload) }}</td>
            <td>{{ edcliveFormatBytes($router->dailyDownload) }}</td>
            <td>{{ $router->latestTelemetryToday->connected_clients ?? 0 }}</td>
            <td>{{ optional($router->activation_date)->format('d-m-Y') }}</td>
            <td class="actions-cell">
                <a href="{{ route('edc.routers.show', $router) }}" class="action-icon action-view" title="View Details"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg></a>
                <a href="{{ route('edc.institutions.edit', $router) }}" class="action-icon action-edit" title="Edit Institution"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5z"/></svg></a>
            </td>
        </tr>
    @empty
        <tr><td colspan="13" class="text-center py-5 text-muted">No Routers found.</td></tr>
    @endforelse
</tbody>
            </table>
        </div>
        <div class="table-footer">
            {{ $routers->links('vendor.pagination.simple-tailwind') }}
        </div>
    </div>
@endsection

@push('styles')
<style>
.status-badge-text.pending { background-color: #f59e0b; }
.action-icon.action-refresh { background-color: #0ea5e9; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateUrlAndReload(key, value) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', '1');
        if (!value) { url.searchParams.delete(key); }
        else { url.searchParams.set(key, value); }
        window.location.href = url.toString();
    }
    
    const filters = {
        'ministryFilter': 'ministry',
        'managerFilter': 'manager', 'statusFilter': 'status', 'divisionFilter': 'division',
        'districtFilter': 'district', 'upazilaFilter': 'upazila', 'unionFilter': 'union',
        'perPageFilter': 'per_page'
    };
    for (const [elementId, paramKey] of Object.entries(filters)) {
        const el = document.getElementById(elementId);
        if (el) { el.addEventListener('change', () => updateUrlAndReload(paramKey, el.value)); }
    }
});
</script>
@endpush