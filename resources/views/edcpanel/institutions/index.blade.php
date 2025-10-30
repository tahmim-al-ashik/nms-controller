@extends('edcpanel.layouts.edc')

@section('title','Institution Summary')
@section('breadcrumb') Institution Summary @endsection

@section('content')
    <div class="card">
        <h2 class="summary-title" style="border: none; margin-bottom: 0;">Institution Summary</h2>
        <div style="display: flex; justify-content: center; align-items: center; padding: 1rem 0;">
            <div style="width: 100%; max-width: 250px; position: relative;">
                <canvas id="completionChart"></canvas>
                @if($totalDataEntry === 0)
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: var(--muted); font-weight: bold;">No Data</div>
                @endif
            </div>
            <div id="completion-legend" class="chart-legend" style="flex-direction: column; align-items: flex-start; gap: 0.5rem; margin-left: 2rem;"></div>
        </div>
    </div>

    <div class="card">
        <div class="filters-grid">
            <div class="filter-group"><select id="managerFilter"><option value="">Select Manager</option>@foreach($managers as $manager)<option value="{{ $manager->id }}" @selected(request('manager') == $manager->id)>{{ $manager->name }}</option>@endforeach</select></div>
            <div class="filter-group"><select id="statusFilter"><option value="">Select Status</option><option value="active" @selected(request('status') == 'active')>Active</option><option value="pending" @selected(request('status') == 'pending')>Pending</option><option value="inactive" @selected(request('status') == 'inactive')>Inactive</option></select></div>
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
                @can('institution.create')
                    <a class="btn btn-primary" href="{{ route('edc.institutions.create') }}">+ Add Institution</a>
                @endcan
            </div>
            <div class="table-controls-right">
                <form method="GET" action="{{ route('edc.institutions.index') }}" style="display:flex;gap:10px;align-items:center">
                    @foreach(request()->except(['q', 'page']) as $key => $value)
                        @if($value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
                    @endforeach
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." />
                    <a href="{{ route('edc.institutions.index') }}" class="btn btn-secondary">Clear</a>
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
                    <th>Name</th>
                    <th>EDC Sl. No</th>
                    <th>EMIS Code</th>
                    <th>Head Teacher Mobile</th>
                    <th>Status</th>
                    <th>Activation Date</th>
                    <th>Entry Date</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($institutions as $inst)
                    <tr>
                        <td>{{ ($institutions->currentPage() - 1) * $institutions->perPage() + $loop->iteration }}</td>
                        <td>{{ $inst->institution_name ?? 'N/A' }}</td>
                        <td>{{ $inst->edc_book_sl_no ?? 'N/A' }}</td>
                        <td>{{ $inst->emis_code ?? 'N/A' }}</td>
                        <td>{{ $inst->head_mobile ?? 'N/A' }}</td>
                        <td>
                            @if($inst->is_active)
                                <span class="status-badge-text active">Active</span>
                            @else
                                <span class="status-badge-text inactive">Pending</span>
                            @endif
                        </td>
                        <td>{{ optional($inst->activation_date)->format('d-m-Y H:i A') }}</td>
                        <td>{{ optional($inst->created_at)->format('d-m-Y H:i A') }}</td>
                        <td class="actions-cell">
                            @if(!$inst->is_active)
                                @can('edit_users')
                                    {{-- [THE FIX]: Explicitly defining the 'institution' parameter for robustness --}}
                                    <form action="{{ route('edc.institutions.toggleActivation', ['institution' => $inst]) }}" method="POST" onsubmit="return confirm('Are you sure you want to activate this institution?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="action-icon" style="background-color:#16a34a;" title="Accept/Activate">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022z"/></svg>
                                        </button>
                                    </form>
                                @endcan
                            @else
                                @can('edit_users')
                                     <form action="{{ route('edc.institutions.toggleActivation', ['institution' => $inst]) }}" method="POST" onsubmit="return confirm('Are you sure you want to deactivate this institution?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="action-icon" style="background-color:#ef4444;" title="Deactivate">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/></svg>
                                        </button>
                                    </form>
                                @endcan
                            @endif

                            <a href="{{ route('edc.routers.show', $inst) }}" class="action-icon action-view" title="View Details"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg></a>
                            <a href="{{ route('edc.institutions.edit', $inst) }}" class="action-icon action-edit" title="Edit Institution"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5z"/></svg></a>
                            <form action="{{ route('edc.institutions.destroy', $inst) }}" method="POST" onsubmit="return confirm('Delete this institution permanently?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-icon action-delete" title="Delete Institution">
                                    <svg viewBox="0 0 16 16" fill="currentColor"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-5 text-muted">No Institutions found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            {{ $institutions->links('vendor.pagination.simple-tailwind') }}
        </div>
    </div>
@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Donut Chart ---
    const ctx = document.getElementById('completionChart');
    if (ctx) {
        const totalEntries = {{ $totalDataEntry }};
        const chartData = (totalEntries > 0)
            ? [{{ $dataEntryComplete }}, {{ $dataEntryPending }}]
            : [0, 1]; // Show a full gray circle if no data

        const chartLabels = (totalEntries > 0)
            ? [ `Data Entry Complete: {{ $dataEntryComplete }} ({{$percentComplete}}%)`, `Data Entry Pending: {{ $dataEntryPending }} ({{$percentPending}}%)` ]
            : [ 'No Data', 'No Data' ];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: chartLabels,
                datasets: [{ data: chartData, backgroundColor: ['#16a34a', '#e5e7eb'], borderColor: 'var(--card-bg)', borderWidth: 4, hoverOffset: 4 }]
            },
            options: { responsive: true, cutout: '70%', plugins: { legend: { display: false }, tooltip: { enabled: false } } },
            plugins: [{
                id: 'customLegend',
                afterUpdate: function(chart) {
                    const legendContainer = document.getElementById('completion-legend');
                    legendContainer.innerHTML = '';
                    if (totalEntries > 0) {
                        chart.data.labels.forEach((label, index) => {
                            const color = chart.data.datasets[0].backgroundColor[index];
                            const legendItem = document.createElement('div');
                            legendItem.className = 'legend-item';
                            legendItem.innerHTML = `<span class="legend-dot" style="background-color: ${color}"></span> ${label}`;
                            legendContainer.appendChild(legendItem);
                        });
                    }
                    const totalLi = document.createElement('div');
                    totalLi.className = 'legend-item';
                    totalLi.innerHTML = `<span>Total Data Entry: <strong>${totalEntries}</strong></span>`;
                    legendContainer.appendChild(totalLi);
                }
            }]
        });
    }

    // --- Filters ---
    function updateUrlAndReload(key, value) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', '1');
        if (!value) { url.searchParams.delete(key); }
        else { url.searchParams.set(key, value); }
        window.location.href = url.toString();
    }
    const filters = {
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

