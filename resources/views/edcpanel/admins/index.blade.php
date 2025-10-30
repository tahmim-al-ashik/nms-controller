@extends('edcpanel.layouts.edc')

@section('title','Admins - EDC')
@section('breadcrumb') Admins @endsection

@section('content')
    {{-- Filter card - Now functional --}}
    <div class="card">
        <div class="filters-grid" data-filter-scope>
            <div class="filter-group">
                <label for="statusFilter" class="sr-only">Status</label>
                <select id="statusFilter" data-role="status-filter" aria-label="Filter by status">
                    <option value="all" @selected(!request('status'))>All Statuses</option>
                    <option value="active" @selected(request('status') == 'active')>Active</option>
                    <option value="inactive" @selected(request('status') == 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="filter-group"><select aria-label="Filter 2"><option>Filter by Role...</option></select></div>
            <div class="filter-group"><select aria-label="Filter 3"><option>Filter by ISP...</option></select></div>
        </div>
    </div>

    {{-- Table card --}}
    <div class="card">
        <div class="table-controls">
            <div class="table-controls-left">
                <a href="{{ route('edc.admins.index', array_merge(request()->query(), ['export' => 'true'])) }}" class="btn btn-secondary">Export</a>
                <select id="perPageFilter" aria-label="Rows per page">
                    <option value="20" @selected(request('per_page', 20) == 20)>20</option>
                    <option value="50" @selected(request('per_page') == 50)>50</option>
                    <option value="100" @selected(request('per_page') == 100)>100</option>
                </select>
                <a class="btn btn-primary" href="{{ route('edc.admins.create') }}">+ Add Admin</a>
                  @can('user.bulk.add')
        <a class="btn btn-primary" href="{{ route('edc.admins.bulk.add.form') }}" style="background-color: #059669;">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 4px;"><path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/><path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z"/></svg>
            Bulk Add
        </a>
    @endcan
            </div>
            <div class="table-controls-right">
                <form method="GET" action="{{ route('edc.admins.index') }}" style="display:flex;gap:10px;align-items:center">
                    @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                    @if(request('per_page')) <input type="hidden" name="per_page" value="{{ request('per_page') }}"> @endif
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search..." />
                    <button class="btn btn-secondary" type="submit">Search</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>SL</th>
                    <th>Manager Name</th>
                    <th>Username</th>
                    <th>Password</th>
{{--                    <th>Ministries / ISP</th>--}}
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                        <td>{{ $u->name }}</td>
                        <td>
                            <span class="js-username">{{ $u->username }}</span>
                            <button class="icon-btn js-copy-username" title="Copy Username"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1z"/></svg></button>
                        </td>
                        <td>
                            @if($u->password_plain)
                                <span class="js-password" data-actual="{{ $u->password_plain }}" data-visible="false">●●●●●●</span>
                                <button class="icon-btn js-toggle-password" title="View Password"><svg fill="currentColor" viewBox="0 0 16 16" class="eye-icon"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/></svg></button>
                            @else
                                <span>—</span>
                            @endif
                        </td>
{{--                        <td>--}}
{{--                            <div class="ministry-list-container">--}}
{{--                                @forelse($u->ministries as $ministry)--}}
{{--                                    <span class="ministry-badge">{{ $ministry->name }}</span>--}}
{{--                                @empty--}}
{{--                                    @if(!$u->isp)—@endif--}}
{{--                                @endforelse--}}
{{--                            </div>--}}
{{--                            @if($u->isp)--}}
{{--                                <small class="isp-tag @if($u->ministries->isNotEmpty()) mt-2 @endif">ISP: {{ $u->isp->name }}</small>--}}
{{--                            @endif--}}
{{--                        </td>--}}
                        <td>
                            @if($u->is_active)
                                <span class="status-badge-text active">Active</span>
                            @else
                                <span class="status-badge-text inactive">Inactive</span>
                            @endif
                        </td>
                        <td>{{ optional($u->created_at)->format('d-m-Y') }}</td>
                        <td class="actions-cell">
                            <a href="{{ route('edc.admins.show', $u) }}" class="action-icon action-view" title="View Details"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg></a>
                            @can('user.activate')
                                @if(auth()->id() !== $u->id && !$u->hasRole('super_admin'))
                                    <form action="{{ route('edc.admins.activation.toggle', $u) }}" method="POST" onsubmit="return confirm('Are you sure?')">@csrf @method('PATCH')<button type="submit" class="action-icon" title="{{ $u->is_active ? 'Suspend' : 'Activate' }}" style="background-color:{{$u->is_active ? '#ef4444':'#22c55e'}};">{!! $u->is_active ? '<svg viewBox="0 0 16 16"><path d="M8 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13zM3.404 4.81l7.786 7.786A5.5 5.5 0 0 1 3.404 4.81zm9.192 6.38L4.81 3.404A5.5 5.5 0 0 1 12.596 11.19z"/></svg>' : '<svg viewBox="0 0 16 16"><path d="M13.485 1.929 6 9.414 2.515 5.929l-1.414 1.414L6 12.243l9.9-9.9-1.415-1.414z"/></svg>' !!}</button></form>
                                @endif
                            @endcan
                            @can('user.update.any')
                                <a href="{{ route('edc.admins.permissions.edit', $u) }}" class="action-icon action-edit" title="Edit Permissions"><svg fill="currentColor" viewBox="0 0 16 16"><path d="M5.338 1.59a.5.5 0 0 1 .32.32l.5 1.671a.5.5 0 0 1-.319.533l-1.07.356a.5.5 0 0 1-.533-.319l-.5-1.671a.5.5 0 0 1 .32-.32l1.07-.356a.5.5 0 0 1 .533.319z"/><path d="M8 1a2 2 0 0 1 2 2v2H6V3a2 2 0 0 1 2-2zm0 5a2 2 0 0 1 2 2v2H6V8a2 2 0 0 1 2-2zm0 5a2 2 0 0 1 2 2v2H6v-2a2 2 0 0 1 2-2z"/><path d="M10.838 1.59a.5.5 0 0 0-.32.32l-.5 1.671a.5.5 0 0 0 .319.533l1.07.356a.5.5 0 0 0 .533-.319l.5-1.671a.5.5 0 0 0-.32-.32l-1.07-.356a.5.5 0 0 0-.533.319z"/></svg></a>

                                {{-- START: ADD THIS DELETE BUTTON FORM --}}
                                @if(auth()->id() !== $u->id && !$u->hasRole('super_admin'))
                                    <form action="{{ route('edc.admins.destroy', $u) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to permanently delete this user? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon action-delete" title="Delete User">
                                            <svg viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg>
                                        </button>
                                    </form>
                                @endif
                                {{-- END: ADD THIS DELETE BUTTON FORM --}}
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">No users found matching your criteria.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            {{ $users->links('vendor.pagination.simple-tailwind') }}
        </div>
    </div>
@endsection

@push('scripts')
    {{-- This script block is correct and does not need changes --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function updateUrlAndReload(key, value) {
                const url = new URL(window.location.href);
                url.searchParams.set('page', '1');
                if (value === 'all' || !value) {
                    url.searchParams.delete(key);
                } else {
                    url.searchParams.set(key, value);
                }
                window.location.href = url.toString();
            }
            const statusFilter = document.getElementById('statusFilter');
            if (statusFilter) {
                statusFilter.addEventListener('change', function() {
                    updateUrlAndReload('status', this.value);
                });
            }
            const perPageFilter = document.getElementById('perPageFilter');
            if (perPageFilter) {
                perPageFilter.addEventListener('change', function() {
                    updateUrlAndReload('per_page', this.value);
                });
            }
        });
    </script>
@endpush
