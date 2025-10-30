@extends('edcpanel.layouts.edc')

@section('title','Dashboard - EDC')
@section('breadcrumb')Dashboard @endsection

@section('content')
    <div class="card">
        <div class="filters-grid">
            <div class="filter-group">
                <select id="ministryFilter">
                    <option value="">All Ministries</option>
                    @foreach($ministries as $ministry)
                        <option value="{{ $ministry->id }}" @selected(request('ministry') == $ministry->id)>{{ $ministry->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group"><select id="divisionFilter"><option value="">All Divisions</option>@foreach($divisions as $d)<option value="{{ $d->name }}" @selected(request('division') == $d->name)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="districtFilter"><option value="">All Districts</option>@foreach($districts as $d)<option value="{{ $d->name }}" @selected(request('district') == $d->name)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="upazilaFilter"><option value="">All Upazilas</option>@foreach($upazilas as $u)<option value="{{ $u->name }}" @selected(request('upazila') == $u->name)>{{ $u->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="unionFilter"><option value="">All Unions</option>@foreach($unions as $u)<option value="{{ $u->name }}" @selected(request('union') == $u->name)>{{ $u->name }}</option>@endforeach</select></div>
            <a href="{{ route('edc.dashboard') }}" class="reset-button" aria-label="Reset filters">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/><path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/></svg>
                Reset
            </a>
        </div>
    </div>

    <div class="card">
        <div class="donut-chart large-donut-chart">
            {{-- [THE FIX]: Replaced SVG with a Canvas for Chart.js --}}
            <div style="position: relative; width: 100%; max-width: 250px; margin: 1rem auto;">
                <canvas id="mainDonutChart"></canvas>
            </div>
        </div>
        <div class="chart-summary">
            <p class="total">Total Institution: {{ number_format($totalRouters) }}</p>
            <p class="rate">Activation Rate: {{ $activationRate }}%</p>
        </div>
        <div class="chart-legend" aria-label="Legend">
            <div class="legend-item"><span class="legend-dot" style="background:#16a34a"></span>Active: {{ number_format($totalActive) }}</div>
            <div class="legend-item"><span class="legend-dot" style="background:#dc2626"></span>Inactive: {{ number_format($totalInactive) }}</div>
            <div class="legend-item"><span class="legend-dot" style="background:#facc15"></span>Pending: {{ number_format($totalPending) }}</div>
        </div>
    </div>

    <div class="card">
        <h2 class="summary-title">Institution Summary by Ministry</h2>
        <div class="summary-grid">
            @forelse($ministryStats as $ministry)
                <div class="summary-item">
                    <h3>{{ $ministry['name'] }}</h3>
                    {{-- [THE FIX]: Replaced SVG with a Canvas for Chart.js --}}
                    <div class="donut-chart small-donut-chart">
                         <div style="position: relative; width: 100%; max-width: 150px; margin: 0 auto;">
                            <canvas id="ministryChart_{{ $loop->index }}"></canvas>
                        </div>
                    </div>
                    <dl class="stats-list">
                        <dt><span>Total</span></dt><dd>{{ number_format($ministry['total']) }}</dd>
                        <dt><span>Active</span></dt><dd>{{ number_format($ministry['active_total']) }}</dd>
                        <dt><span>Inactive</span></dt><dd>{{ number_format($ministry['inactive']) }}</dd>
                        <dt><span>Pending</span></dt><dd>{{ number_format($ministry['pending']) }}</dd>
                        <dt><span>Activation Rate</span></dt><dd>{{ $ministry['activationRate'] }}%</dd>
                    </dl>
                </div>
            @empty
                <p class="text-center text-muted" style="grid-column: 1 / -1;">No institution data found for the selected criteria.</p>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ======================================================================
    // === [THE FIX]: Replaced entire script with reliable Chart.js code   ===
    // ======================================================================

    const chartColors = ['#16a34a', '#dc2626', '#facc15']; // Active, Inactive, Pending

    // --- Main Donut Chart ---
    const mainCtx = document.getElementById('mainDonutChart');
    if (mainCtx) {
        new Chart(mainCtx, {
            type: 'doughnut',
            data: {
                labels: ['Active & Online', 'Inactive', 'Pending'],
                datasets: [{
                    data: [
                        {{ $totalActiveOnline }},
                        {{ $totalInactive }},
                        {{ $totalPending }}
                    ],
                    backgroundColor: chartColors,
                    borderColor: '#fff',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },
            options: { responsive: true, cutout: '70%', plugins: { legend: { display: false }, tooltip: { enabled: true } } }
        });
    }

    // --- Per-Ministry Donut Charts ---
    @foreach($ministryStats as $ministry)
        const ministryCtx_{{ $loop->index }} = document.getElementById('ministryChart_{{ $loop->index }}');
        if (ministryCtx_{{ $loop->index }}) {
            new Chart(ministryCtx_{{ $loop->index }}, {
                type: 'doughnut',
                data: {
                    labels: ['Active & Online', 'Inactive', 'Pending'],
                    datasets: [{
                        data: [
                            {{ $ministry['active_online'] }},
                            {{ $ministry['inactive'] }},
                            {{ $ministry['pending'] }}
                        ],
                        backgroundColor: chartColors,
                        borderColor: '#fff',
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: { responsive: true, cutout: '65%', plugins: { legend: { display: false }, tooltip: { enabled: true } } }
            });
        }
    @endforeach

    // --- Filter JavaScript ---
    function updateUrlAndReload(key, value) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', '1');
        if (!value) { url.searchParams.delete(key); }
        else { url.searchParams.set(key, value); }
        window.location.href = url.toString();
    }
    
    const filters = {
        'ministryFilter': 'ministry', 'divisionFilter': 'division',
        'districtFilter': 'district', 'upazilaFilter': 'upazila', 'unionFilter': 'union'
    };

    for (const [elementId, paramKey] of Object.entries(filters)) {
        const el = document.getElementById(elementId);
        if (el) { el.addEventListener('change', () => updateUrlAndReload(paramKey, el.value)); }
    }
});
</script>
@endpush