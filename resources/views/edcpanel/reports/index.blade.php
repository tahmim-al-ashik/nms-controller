@extends('edcpanel.layouts.edc')

@section('title', 'Reports')
@section('breadcrumb') Reports @endsection

@section('content')
    <div class="card">
        <div class="page-main-title">
            Router Report
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Institution Name</th>
                    <th>Ministry</th>
                    <th>ISP</th>
                    <th>MAC Address</th>
                    <th>Status</th>
                    <th>Activation Date</th>
                </tr>
                </thead>
                <tbody>
                @forelse($routers as $router)
                    <tr>
                        <td>{{ $router->institution_name ?? 'N/A' }}</td>
                        <td>{{ $router->ministry->name ?? 'N/A' }}</td>
                        <td>{{ $router->creator->isp->name ?? 'N/A' }}</td>
                        <td>{{ $router->mac_address }}</td>
                        <td>
                            <span class="status-badge-text {{ $router->tr069_status === 'online' ? 'active' : 'inactive' }}">
                                {{ ucfirst($router->tr069_status ?? 'Unknown') }}
                            </span>
                        </td>
                        <td>{{ optional($router->activation_date)->format('d M, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No data found for your assigned scope.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            {{ $routers->links('vendor.pagination.simple-tailwind') }}
        </div>
    </div>
@endsection
