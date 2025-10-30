@extends('edcpanel.layouts.edc')

@section('title','Project Admins - EDC')
@section('breadcrumb') Project Admins @endsection

@section('content')
    <div class="card">
        {{-- Filter Section --}}
        <div class="filters-grid">
             <div class="filter-group">
                <select id="statusFilter" aria-label="Filter by Status">
                    <option value="">Select Status</option>
                    <option value="active" @selected(request('status') == 'active')>Active</option>
                    <option value="inactive" @selected(request('status') == 'inactive')>Suspend</option>
                </select>
            </div>
            <div class="filter-group"><select><option>Select Division</option></select></div>
            <div class="filter-group"><select><option>Select District</option></select></div>
            <div class="filter-group"><select><option>Select Upazila</option></select></div>
            <div class="filter-group"><select><option>Select Union</option></select></div>
        </div>
    </div>

    <div class="card">
        {{-- Table Controls Section --}}
        <div class="table-controls">
            <div class="table-controls-left">
                <a href="#" class="btn btn-secondary">Export</a>
                <select id="perPageFilter" aria-label="Rows per page">
                    <option value="10" @selected(request('per_page', 10) == 10)>10</option>
                    <option value="25" @selected(request('per_page', 25) == 25)>25</option>
                    <option value="50" @selected(request('per_page', 50) == 50)>50</option>
                </select>
                <a class="btn btn-primary" href="{{ route('edc.project-admins.create') }}">+ Create Project</a>
            </div>
            <div class="table-controls-right">
                <form method="GET" action="{{ route('edc.project-admins.index') }}" style="display:flex;gap:10px;align-items:center">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." />
                    <a href="{{ route('edc.project-admins.index') }}" class="btn btn-secondary">Clear</a>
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
                    <th>Project Name</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Total Institution</th>
                    <th>Activation Date</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($projectAdmins as $user)
                    <tr>
                        <td>{{ ($projectAdmins->currentPage() - 1) * $projectAdmins->perPage() + $loop->iteration }}</td>
                        <td>{{ $user->name }} ({{ $user->isp?->name ?? 'N/A' }})</td>
                        <td>
                            <span class="js-username">{{ $user->username }}</span>
                            <button class="icon-btn js-copy-username" title="Copy Username"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1z"/></svg></button>
                        </td>
                        <td>
                            @if($user->password_plain)
                                <span class="js-password" data-actual="{{ $user->password_plain }}" data-visible="false">●●●●●●</span>
                                <button class="icon-btn js-toggle-password" title="View Password"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/></svg></button>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                        <td>{{ $user->district ?? 'N/A' }}</td>
                        <td>
                            @if($user->is_active)
                                <span class="status-badge-text active">Active</span>
                            @else
                                <span class="status-badge-text inactive">Suspend</span>
                            @endif
                        </td>
                        <td>{{ $user->ministries_count }}</td>
                        <td>{{ optional($user->created_at)->format('d-m-Y h:i A') }}</td>
                        <td class="actions-cell">
                            {{-- View Details --}}
                            <a href="{{ route('edc.admins.show', $user) }}" class="action-icon action-view" title="View Details"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg></a>

                            {{-- Activate/Suspend --}}
                            @can('user.activate')
                                @if(auth()->id() !== $user->id && !$user->hasRole('super_admin'))
                                    <form action="{{ route('edc.admins.activation.toggle', $user) }}" method="POST" onsubmit="return confirm('Are you sure?')">@csrf @method('PATCH')<button type="submit" class="action-icon" title="{{ $user->is_active ? 'Suspend' : 'Activate' }}" style="background-color:{{$user->is_active ? '#ef4444':'#22c55e'}};">{!! $user->is_active ? '<svg viewBox="0 0 16 16"><path d="M8 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13zM3.404 4.81l7.786 7.786A5.5 5.5 0 0 1 3.404 4.81zm9.192 6.38L4.81 3.404A5.5 5.5 0 0 1 12.596 11.19z"/></svg>' : '<svg viewBox="0 0 16 16"><path d="M13.485 1.929 6 9.414 2.515 5.929l-1.414 1.414L6 12.243l9.9-9.9-1.415-1.414z"/></svg>' !!}</button></form>
                                @endif
                            @endcan

                            @can('user.update.any')
                                {{-- Edit Permissions --}}
                                <a href="{{ route('edc.admins.permissions.edit', $user) }}" class="action-icon action-permissions" title="Edit Permissions"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M5.338 1.59a.5.5 0 0 1 .32.32l.5 1.671a.5.5 0 0 1-.319.533l-1.07.356a.5.5 0 0 1-.533-.319l-.5-1.671a.5.5 0 0 1 .32-.32l1.07-.356a.5.5 0 0 1 .533.319z"/><path d="M8 1a2 2 0 0 1 2 2v2H6V3a2 2 0 0 1 2-2zm0 5a2 2 0 0 1 2 2v2H6V8a2 2 0 0 1 2-2zm0 5a2 2 0 0 1 2 2v2H6v-2a2 2 0 0 1 2-2z"/><path d="M10.838 1.59a.5.5 0 0 0-.32.32l-.5 1.671a.5.5 0 0 0 .319.533l1.07.356a.5.5 0 0 0 .533-.319l.5-1.671a.5.5 0 0 0-.32-.32l-1.07-.356a.5.5 0 0 0-.533.319z"/></svg></a>
                                
                                {{-- Edit User Details --}}
                                <a href="{{ route('edc.admins.edit', $user) }}" class="action-icon action-edit" title="Edit User"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5z"/></svg></a>
                                
                                {{-- Delete User --}}
                                @if(auth()->id() !== $user->id && !$user->hasRole('super_admin'))
                                    <form action="{{ route('edc.admins.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user permanently?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-icon action-delete" title="Delete User"><svg viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg></button>
                                    </form>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center py-5 text-muted">No Project Admins found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer">
            {{ $projectAdmins->links('vendor.pagination.simple-tailwind') }}
        </div>
    </div>
@endsection

@push('scripts')
{{-- JavaScript for filters is needed here --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function updateUrlAndReload(key, value) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', '1');
            if (!value || value === 'all' || value === '') {
                url.searchParams.delete(key);
            } else {
                url.searchParams.set(key, value);
            }
            window.location.href = url.toString();
        }
        
        const filters = {
            'statusFilter': 'status',
            // Add other filter IDs and keys here if they become functional
            'perPageFilter': 'per_page'
        };
        
        for (const [elementId, paramKey] of Object.entries(filters)) {
            const filterElement = document.getElementById(elementId);
            if (filterElement) {
                filterElement.addEventListener('change', function() {
                    updateUrlAndReload(paramKey, this.value);
                });
            }
        }
    });
</script>
@endpush