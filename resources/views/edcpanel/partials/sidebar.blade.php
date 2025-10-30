<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="{{ Vite::asset('resources/assets/edc-logo.png') }}" alt="EDC Logo" class="logo" />
    </div>

    <nav class="sidebar-nav" aria-label="Primary">
        <h3 class="menu-title">Menu</h3>
        <ul>
            {{-- 1. DASHBOARD --}}
            <li class="nav-item">
                <a href="{{ route('edc.dashboard') }}" class="{{ request()->routeIs('edc.dashboard') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z"/></svg>
                    Dashboard
                </a>
            </li>

            {{-- 2. USER MANAGEMENT (LOGIC RESTRUCTURED FOR CLARITY) --}}

            {{-- Menus for Super Admin and Admin --}}
            @role('super_admin|admin')
            <li class="nav-item">
                <a href="{{ route('edc.admins.index') }}" class="{{ request()->routeIs('edc.admins.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M15 14s1 0 1-1-1-4-6-4s-6 3-6 4-1 1-1 1h10zM8 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/></svg>
                    Admins
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('edc.project-admins.index') }}" class="{{ request()->routeIs('edc.project-admins.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4z"/></svg>
                    Project Admins
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('edc.ministry-admins.index') }}" class="{{ request()->routeIs('edc.ministry-admins.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path d="M2 13.5V7h1v6.5a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5V7h1v6.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5zm11-11L8 6 3 2.5 8 0l5 2.5zM8 7a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/></svg>
                    Ministry Admins
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('edc.project-managers.index') }}" class="{{ request()->routeIs('edc.project-managers.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path d="M2 13.5V7h1v6.5a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5V7h1v6.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5zm4.5-5a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM6 10.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm-2-5a.5.5 0 0 0 0 1h1.5a.5.5 0 0 0 0-1H4z"/></svg>
                    Project Managers
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('edc.ministry-managers.index') }}" class="{{ request()->routeIs('edc.ministry-managers.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M15 14s1 0 1-1-1-4-6-4s-6 3-6 4 1 1 1 1h12zm-8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path fill-rule="evenodd" d="M11 5.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V8.707L11.707 9.5l-1-1L12 7.207V6h-1.5a.5.5 0 0 1-.5-.5z"/></svg>
                    Ministry Managers
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('edc.project-supervisors.index') }}" class="{{ request()->routeIs('edc.project-supervisors.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M15 14s1 0 1-1-1-4-6-4s-6 3-6 4 1 1 1 1h12zm-8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0zm10-4H6.5A.5.5 0 0 0 6 1.5v1A.5.5 0 0 0 6.5 3H10v1H6.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5H10v1H6.5A.5.5 0 0 0 6 7.5v1A.5.5 0 0 0 6.5 9H10v1H6.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5z"/></svg>
                    Project Supervisors
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('edc.supervisors.index') }}" class="{{ request()->routeIs('edc.supervisors.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/><path fill-rule="evenodd" d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zM4 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/></svg>
                    Supervisors
                </a>
            </li>
            @endrole

            {{-- Menus for Project Admin --}}
            @role('project_admin')
            <li class="nav-item">
                <a href="{{ route('edc.project-managers.index') }}" class="{{ request()->routeIs('edc.project-managers.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path d="M2 13.5V7h1v6.5a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5V7h1v6.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5zm4.5-5a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM6 10.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm-2-5a.5.5 0 0 0 0 1h1.5a.5.5 0 0 0 0-1H4z"/></svg>
                    Project Managers
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('edc.project-supervisors.index') }}" class="{{ request()->routeIs('edc.project-supervisors.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 16 16"><path d="M15 14s1 0 1-1-1-4-6-4s-6 3-6 4 1 1 1 1h12zm-8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0zm10-4H6.5A.5.5 0 0 0 6 1.5v1A.5.5 0 0 0 6.5 3H10v1H6.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5H10v1H6.5A.5.5 0 0 0 6 7.5v1A.5.5 0 0 0 6.5 9H10v1H6.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5z"/></svg>
                    Project Supervisors
                </a>
            </li>
            @endrole

            {{-- INSTITUTIONS MENU --}}
            @can('institution.view.any')
                @php
                    // This logic is now correct for all roles
                    $user = auth()->user();
                    $sidebarMinistries = collect();
                   if ($user->hasRole(['project_admin', 'project_supervisor', 'project_manager'])) {
                        $projectAdmin = $user->hasRole('project_admin') ? $user : $user->creator;
                        if ($projectAdmin && $projectAdmin->isp_id) {
                            $routerMinistryIds = \App\Models\Router::whereHas('creator', fn($q) => $q->where('isp_id', $projectAdmin->isp_id))
                                                    ->select('ministry_id')->distinct()->pluck('ministry_id');
                            $sidebarMinistries = \App\Models\Ministry::whereIn('id', $routerMinistryIds)->orderBy('name')->get();
                        }
                    } else {
                         $sidebarMinistries = $user->hasRole('super_admin')
                            ? \App\Models\Ministry::orderBy('name')->get()
                            : $user->ministries()->orderBy('name')->get();
                    }
                @endphp

{{--                @php--}}
{{--                    $user = auth()->user();--}}
{{--                    $sidebarMinistries = collect();--}}

{{--                    // CHANGE THIS LINE--}}
{{--                    if ($user->hasRole(['project_admin', 'project_supervisor', 'project_manager'])) {--}}
{{--                        $projectAdmin = $user->creator; // Works for managers/supervisors--}}
{{--                        // If the user is a project_admin, they are their own reference point--}}
{{--                        if ($user->hasRole('project_admin')) {--}}
{{--                            $projectAdmin = $user;--}}
{{--                        }--}}

{{--                        if ($projectAdmin && $projectAdmin->isp_id) {--}}
{{--                            $routerMinistryIds = \App\Models\Router::whereHas('creator', fn($q) => $q->where('isp_id', $projectAdmin->isp_id))--}}
{{--                                                    ->select('ministry_id')->distinct()->pluck('ministry_id');--}}
{{--                            $sidebarMinistries = \App\Models\Ministry::whereIn('id', $routerMinistryIds)->orderBy('name')->get();--}}
{{--                        }--}}
{{--                    } else {--}}
{{--                         $sidebarMinistries = $user->hasRole('super_admin')--}}
{{--                            ? \App\Models\Ministry::orderBy('name')->get()--}}
{{--                            : $user->ministries()->orderBy('name')->get();--}}
{{--                    }--}}
{{--                @endphp--}}

                <li class="nav-item {{ request()->routeIs(['edc.institutions.*', 'edc.routers.*', 'edc.qos.*', 'edc.qc.*']) ? 'open' : '' }}">
                    <a href="#" class="submenu-toggle" aria-expanded="{{ request()->routeIs(['edc.institutions.*', 'edc.routers.*', 'edc.qos.*', 'edc.qc.*']) ? 'true' : 'false' }}">
                        <span style="display:inline-flex;gap:8px;align-items:center">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M1 14h14V6H1v8zm1-9h12V3H2v2z"/></svg>
                            Institutions
                        </span>
                        <i class="nav-item-toggle">+</i>
                    </a>
                    <ul class="submenu" aria-label="Institutions submenu">
                        @forelse($sidebarMinistries as $m)
                            <li class="inst-item">
                                <a href="{{ route('edc.institutions.index', ['ministry' => $m->id]) }}" class="{{ request('ministry') == $m->id ? 'active' : '' }}">
                                    <span>{{ $m->name }}</span>
                                </a>
                                <button type="button" class="kebab-btn js-inst-menu-btn" data-menu-id="inst-menu-{{ $m->id }}">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg>
                                </button>
                                <div id="inst-menu-{{ $m->id }}" class="mini-menu" role="menu" aria-hidden="true">
                                    <a role="menuitem" href="{{ route('edc.institutions.index', ['ministry' => $m->id]) }}">Institution List</a>
                                    <a role="menuitem" href="{{ route('edc.routers.index', ['ministry' => $m->id]) }}">Router List</a>
                                    @can('institution.create')
                                        <a role="menuitem" href="{{ route('edc.institutions.create', ['ministry' => $m->id]) }}">Add Institution</a>
                                    @endcan
                                    <a role="menuitem" href="{{ route('edc.qos.index', ['ministry' => $m->id]) }}">QoS List</a>
                                    <a role="menuitem" href="{{ route('edc.qc.internal.index', ['ministry' => $m->id]) }}">QC List</a>
                                </div>
                            </li>
                        @empty
                            <li class="inst-item">
                                <span class="disabled">No institutions found</span>
                            </li>
                        @endforelse
                        @can('institution.create')
                            <li class="inst-item add-new">
                                <a href="{{ route('edc.institutions.create') }}">+ Add New Institution</a>
                            </li>
                        @endcan

                         @can('system.bulk_import')
        <li class="nav-item">
            <a href="{{ route('edc.bulk-import.index') }}" class="{{ request()->routeIs('edc.bulk-import.*') ? 'active' : '' }}">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/><path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z"/></svg>
                Bulk Import
            </a>
        </li>
    @endcan
                    </ul>
                </li>
            @endcan

            {{-- REPORTS --}}
            @can('report.view')
                <li class="nav-item">
                    <a href="{{ route('edc.reports.index') }}" class="{{ request()->routeIs('edc.reports.*') ? 'active' : '' }}">
                        <svg fill="currentColor" viewBox="0 0 16 16" width="16" height="16"><path d="M4 11H2V6h2v5zm4 0H6V4h2v7zm4 0h-2V2h2v9z"/><path d="M2 1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H2zm12 1v12h-1V3.362l-3.216 2.75L8.25 4.516 4.342 7.16 2 5.5V2h12z"/></svg>
                        Reports
                    </a>
                </li>
            @endcan
        </ul>
    </nav>

    <div class="sidebar-footer">
        {{-- User Profile and Logout Form --}}
        <div class="user-menu" aria-hidden="true">
            <ul>
                <li><a href="{{ route('edc.profile.show') }}">Profile</a></li>
                <li>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Log out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </li>
            </ul>
        </div>
        <div class="user-profile" tabindex="0" aria-haspopup="true" aria-expanded="false" aria-controls="user-menu">
            <div class="user-profile-info">
                <div class="avatar">
                    <svg width="20" height="20" fill="#fff" viewBox="0 0 16 16"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/></svg>
                </div>
                <span class="username">{{ auth()->user()->username ?? 'User' }}</span>
            </div>
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z" transform="translate(0, 4)" />
            </svg>
        </div>
    </div>
</aside>
