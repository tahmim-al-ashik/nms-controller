@extends('edcpanel.layouts.edc')

@section('title', 'Admin Details - ' . $user->name)
@section('breadcrumb', 'Admins > Details')

@section('content')
    {{-- The main card now acts as the primary container, matching your list page layout --}}
    <div class="card">
        {{-- The user profile header is now inside the main card --}}
        <header class="edc-figma-header">
            <div class="edc-figma-header-left">
                <div class="edc-figma-avatar">
                    <img src="https://i.pravatar.cc/150?u={{ $user->email }}" alt="User Avatar">
                </div>
                <div class="edc-figma-header-info">
                    <h1>{{ $user->name }}</h1>
                    <p>User since: {{ optional($user->created_at)->format('d-m-Y h:i A') ?? 'N/A' }}</p>
                    @if ($user->is_active)
                        <div class="edc-figma-status active">ACTIVE</div>
                    @else
                        <div class="edc-figma-status inactive">INACTIVE</div>
                    @endif
                </div>
            </div>
            <div class="edc-figma-header-right">
                <a href="{{ route('edc.admins.edit', ['admin' => $user]) }}" class="edc-figma-edit-btn">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zM11.707 6.5l-7.5 7.5a.5.5 0 0 1-.354.146H.5a.5.5 0 0 1-.5-.5v-3.5a.5.5 0 0 1 .146-.354l7.5-7.5l3.5 3.5zM2 13.5v1h1v-1H2zm1.5-1.5H2v-1h1.5v1z"/></svg>
                    Edit
                </a>
            </div>
        </header>

        {{-- The two-column grid for details --}}
        <div class="edc-figma-grid">
            {{-- Personal Information Card --}}
            <div class="edc-figma-card">
                <h2>Personal Information</h2>
                <div class="edc-figma-details-list">
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Name</span>
                        <span class="edc-figma-details-value">: {{ $user->name }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Mobile No</span>
                        <span class="edc-figma-details-value">: {{ $user->mobile_number ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Whatsapp No</span>
                        <span class="edc-figma-details-value">: {{ $user->whatsapp_number ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Email</span>
                        <span class="edc-figma-details-value">: {{ $user->email }}</span>
                    </div>
                </div>
            </div>

            {{-- Residential Address Card --}}
            <div class="edc-figma-card">
                <h2>Residential Address</h2>
                <div class="edc-figma-details-list">
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Latitude</span>
                        <span class="edc-figma-details-value">: {{ $user->latitude ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Longitude</span>
                        <span class="edc-figma-details-value">: {{ $user->longitude ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Division</span>
                        <span class="edc-figma-details-value">: {{ $user->division ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">District</span>
                        <span class="edc-figma-details-value">: {{ $user->district ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Upazila / Thana</span>
                        <span class="edc-figma-details-value">: {{ $user->upazila ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Union / Paurosova</span>
                        <span class="edc-figma-details-value">: {{ $user->union ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Village</span>
                        <span class="edc-figma-details-value">: {{ $user->village ?? 'N/A' }}</span>
                    </div>
                    <div class="edc-figma-details-row">
                        <span class="edc-figma-details-key">Address Direction</span>
                        <span class="edc-figma-details-value">: {{ $user->address_direction ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
