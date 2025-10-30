@extends('edcpanel.layouts.edc')

@php
// Helper function to format data for display
if (!function_exists('edcliveFormatBytes')) {
    function edcliveFormatBytes($bytes, $decimals = 2) {
        if ($bytes <= 0) return '0 Bytes';
        $k = 1024; $dm = $decimals < 0 ? 0 : $decimals; $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes, $k));
        return round($bytes / ($k ** $i), $dm) . ' ' . $sizes[$i];
    }
}
@endphp

@section('title', 'QC Internal')
@section('breadcrumb') QC Internal @endsection

@section('content')
    {{-- Top Summary Card Placeholder
    <div class="card">
        <h2 class="summary-title" style="border: none; margin-bottom: 0;">QC Status Summary (Placeholder)</h2>
        <p class="text-center text-muted">A summary chart for QC statuses can be added here.</p>
    </div> --}}

    {{-- Filters and Table Card --}}
    <div class="card">
        {{-- Filters --}}
        <div class="filters-grid">
            {{-- ====================================================================== --}}
            {{-- === [THE FIX IS HERE]: Added the Ministry filter dropdown          === --}}
            {{-- ====================================================================== --}}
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
            {{-- ======================== [END OF FIX] ================================ --}}
            <div class="filter-group"><select id="managerFilter"><option value="">Select Manager</option>@foreach($managers as $manager)<option value="{{ $manager->id }}">{{ $manager->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="statusFilter"><option value="">Select Status</option></select></div>
            <div class="filter-group"><select id="divisionFilter"><option value="">Select Division</option>@foreach($divisions as $d)<option value="{{ $d->name }}">{{ $d->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="districtFilter"><option value="">Select District</option>@foreach($districts as $d)<option value="{{ $d->name }}">{{ $d->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="upazilaFilter"><option value="">Select Upazila</option>@foreach($upazilas as $u)<option value="{{ $u->name }}">{{ $u->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="unionFilter"><option value="">Select Union</option>@foreach($unions as $u)<option value="{{ $u->name }}">{{ $u->name }}</option>@endforeach</select></div>
        </div>
        
        <hr style="margin: 20px 0; border-color: var(--border);">

        {{-- Table Controls --}}
        <div class="table-controls">
            <div class="table-controls-left">
                <a href="#" class="btn btn-secondary">Export</a>
                <select id="perPageFilter" aria-label="Rows per page">
                    <option value="10" @selected(request('per_page', 10) == 10)>10</option>
                    <option value="25" @selected(request('per_page', 25) == 25)>25</option>
                    <option value="50" @selected(request('per_page', 50) == 50)>50</option>
                </select>
            </div>
            <div class="table-controls-right">
                <form method="GET" action="{{ route('edc.qc.internal.index') }}" style="display:flex;gap:10px;align-items:center">
                    @if(request('ministry')) <input type="hidden" name="ministry" value="{{ request('ministry') }}"> @endif
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." />
                    <a href="{{ route('edc.qc.internal.index') }}" class="btn btn-secondary">Clear</a>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>SL</th>
                    <th>EDC SL</th>
                    <th>Name</th>
                    <th>7 Days</th>
                    <th>15 Days</th>
                    <th>30 Days</th>
                    <th>Upload</th>
                    <th>Download</th>
                    <th>QC Status</th>
                    <th>QC by</th>
                    <th>QC Time</th>
                    <th>CreatedAt</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($routers as $router)
                    <tr>
                        <td>{{ $routers->firstItem() + $loop->index }}</td>
                        <td>{{ $router->edc_book_sl_no ?? 'N/A' }}</td>
                        <td>{{ $router->institution_name ?? 'N/A' }}</td>
                        <td>{!! $router->online_7_days ? '<span style="color: #16a34a;">Yes</span>' : '<span style="color: #ef4444;">No</span>' !!}</td>
                        <td>{!! $router->online_15_days ? '<span style="color: #16a34a;">Yes</span>' : '<span style="color: #ef4444;">No</span>' !!}</td>
                        <td>{!! $router->online_30_days ? '<span style="color: #16a34a;">Yes</span>' : '<span style="color: #ef4444;">No</span>' !!}</td>
                        <td>{{ edcliveFormatBytes($router->last_telemetry->bytes_sent ?? 0) }}</td>
                        <td>{{ edcliveFormatBytes($router->last_telemetry->bytes_received ?? 0) }}</td>
                        <td>
                            @if($router->last_qc_check)
                                @if($router->last_qc_check->type == 'QC Passed')
                                    <span class="status-badge-text active">Passed</span>
                                @else
                                    <span class="status-badge-text inactive">Failed</span>
                                @endif
                            @else
                                <span class="status-badge-text" style="background-color: #6b7280;">Pending</span>
                            @endif
                        </td>
                        <td>{{ $router->last_qc_check?->user?->name ?? '—' }}</td>
                        <td>{{ $router->last_qc_check?->created_at->format('d-m-Y') ?? '—' }}</td>
                        <td>{{ $router->created_at->format('d-m-Y') }}</td>
                        <td class="actions-cell">
                            <a href="{{ route('edc.routers.show', $router) }}" class="action-icon" style="background-color: #16a34a;" title="Perform QC">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022z"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="13" class="text-center py-5 text-muted">No institutions found for the selected criteria.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            {{ $routers->links('vendor.pagination.simple-tailwind') }}
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function updateUrlAndReload(key, value) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', '1');
            if (value === '' || value === 'all') { url.searchParams.delete(key); } 
            else { url.searchParams.set(key, value); }
            window.location.href = url.toString();
        }
        
        // --- [THE FIX IS HERE]: Add event listener for the new ministry filter ---
        document.getElementById('ministryFilter').addEventListener('change', e => updateUrlAndReload('ministry', e.target.value));
        
        document.getElementById('perPageFilter').addEventListener('change', e => updateUrlAndReload('per_page', e.target.value));
        // Add event listeners for other filters here if they become functional
    });
</script>
@endpush

