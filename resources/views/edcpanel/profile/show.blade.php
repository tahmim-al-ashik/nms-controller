@extends('edcpanel.layouts.edc')

@section('title', 'My Profile')
@section('breadcrumb') Profile @endsection

@section('content')
<div class="card">
    {{-- Profile Header --}}
    <header class="edc-figma-header">
        <div class="edc-figma-header-left">
            <div class="edc-figma-avatar" style="background-color: #4a5568;">
                {{-- Simple initial for avatar --}}
                <span style="font-size: 2rem; font-weight: 800; color: white;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            </div>
            <div class="edc-figma-header-info">
                <h1>{{ $user->name }}</h1>
                <p>User since: {{ optional($user->created_at)->format('d-m-Y') ?? 'N/A' }}</p>
                @if ($user->is_active)
                    <div class="edc-figma-status active">ACTIVE</div>
                @else
                    <div class="edc-figma-status inactive">INACTIVE</div>
                @endif
            </div>
        </div>
        <div class="edc-figma-header-right">
            <a href="{{ route('edc.profile.edit') }}" class="edc-figma-edit-btn">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zM11.707 6.5l-7.5 7.5a.5.5 0 0 1-.354.146H.5a.5.5 0 0 1-.5-.5v-3.5a.5.5 0 0 1 .146-.354l7.5-7.5l3.5 3.5zM2 13.5v1h1v-1H2zm1.5-1.5H2v-1h1.5v1z"/></svg>
                Edit
            </a>
        </div>
    </header>

    {{-- Details Grid --}}
    <div class="edc-figma-grid">
        {{-- Personal Information Card --}}
        <div class="edc-figma-card">
            <h2>Personal Information</h2>
            <div class="edc-figma-details-list">
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Name</span><span class="edc-figma-details-value">: {{ $user->name }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Username</span><span class="edc-figma-details-value">: {{ $user->username }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Role</span><span class="edc-figma-details-value">: {{ ucfirst(str_replace('_', ' ', $user->getRoleNames()->first() ?? 'N/A')) }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Mobile No</span><span class="edc-figma-details-value">: {{ $user->mobile_number ?? 'N/A' }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Whatsapp No</span><span class="edc-figma-details-value">: {{ $user->whatsapp_number ?? 'N/A' }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Email</span><span class="edc-figma-details-value">: {{ $user->email }}</span></div>
            </div>
        </div>

        {{-- Residential Address Card --}}
        <div class="edc-figma-card">
            <h2>Residential Address</h2>
            <div class="edc-figma-details-list">
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Division</span><span class="edc-figma-details-value">: {{ $user->division ?? 'N/A' }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">District</span><span class="edc-figma-details-value">: {{ $user->district ?? 'N/A' }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Upazila</span><span class="edc-figma-details-value">: {{ $user->upazila ?? 'N/A' }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Union</span><span class="edc-figma-details-value">: {{ $user->union ?? 'N/A' }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Village</span><span class="edc-figma-details-value">: {{ $user->village ?? 'N/A' }}</span></div>
                <div class="edc-figma-details-row"><span class="edc-figma-details-key">Address</span><span class="edc-figma-details-value">: {{ $user->address_direction ?? 'N/A' }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
