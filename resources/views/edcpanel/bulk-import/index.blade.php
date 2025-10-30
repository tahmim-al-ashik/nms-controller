@extends('edcpanel.layouts.edc')

@section('title', 'Bulk Import')
@section('breadcrumb', 'Bulk Import')

@section('content')
<div class="card">
    <div class="page-main-title text-center">Bulk Data Import</div>
    <p class="text-center text-muted">Follow these steps in order to ensure data integrity. Uploading files out of order will result in validation errors.</p>
</div>

<div class="profile-layout-grid" style="grid-template-columns: repeat(3, 1fr); gap: 20px;">
    
    {{-- STEP 1: ISPs --}}
    <div class="card">
        <h3 class="card-title" style="font-size: 1.5rem; text-align: center;">Step 1: Import ISPs</h3>
        <p class="text-muted text-center" style="min-height: 40px;">First, import all Internet Service Providers. This is required for creating Project Admins.</p>
        
        @if(session('success_isp'))
            <div class="alert alert-success">{{ session('success_isp') }}</div>
        @elseif(session('error_isp'))
            <div class="alert alert-danger">{!! session('error_isp') !!}</div>
        @endif

        <a href="{{ route('edc.bulk-import.template.isps') }}" class="btn btn-secondary" style="width: 100%; margin-bottom: 15px;">Download ISP Template</a>

        <form action="{{ route('edc.bulk-import.isps') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <input type="file" name="file" class="form-control" required accept=".csv,.xlsx">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Upload ISPs</button>
        </form>
    </div>

    {{-- STEP 2: USERS --}}
    <div class="card">
        <h3 class="card-title" style="font-size: 1.5rem; text-align: center;">Step 2: Import Users</h3>
        <p class="text-muted text-center" style="min-height: 40px;">Import creator roles (like `project_admin`) first, then dependent roles (like `project_manager`).</p>
        
        @if(session('success_user'))
            <div class="alert alert-success">{{ session('success_user') }}</div>
        @elseif(session('error_user'))
            <div class="alert alert-danger">{!! session('error_user') !!}</div>
        @endif

        <a href="{{ route('edc.bulk-import.template.users') }}" class="btn btn-secondary" style="width: 100%; margin-bottom: 15px;">Download User Template</a>

        <form action="{{ route('edc.bulk-import.users') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <input type="file" name="file" class="form-control" required accept=".csv,.xlsx">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Upload Users</button>
        </form>
    </div>

    {{-- STEP 3: INSTITUTIONS --}}
    <div class="card">
        <h3 class="card-title" style="font-size: 1.5rem; text-align: center;">Step 3: Import Institutions</h3>
        <p class="text-muted text-center" style="min-height: 40px;">Finally, import the institutions, assigning them to the users you just created.</p>
        
        @if(session('success_institution'))
            <div class="alert alert-success">{{ session('success_institution') }}</div>
        @elseif(session('error_institution'))
            <div class="alert alert-danger">{!! session('error_institution') !!}</div>
        @endif

        <a href="{{ route('edc.bulk-import.template.institutions') }}" class="btn btn-secondary" style="width: 100%; margin-bottom: 15px;">Download Institution Template</a>

        <form action="{{ route('edc.bulk-import.institutions') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <input type="file" name="file" class="form-control" required accept=".csv,.xlsx">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Upload Institutions</button>
        </form>
    </div>
</div>
@endsection