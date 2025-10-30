@extends('edcpanel.layouts.edc')

@section('title', 'Bulk Add Users')
@section('breadcrumb', 'Admins > Bulk Add')

@section('content')
<div class="card">
    <div class="page-main-title text-center">Bulk Add Users (Admins, Managers, etc.)</div>

    @if(session('success'))
        <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error') || $errors->any())
        <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {!! session('error') !!}
            @if ($errors->any())
                <ul class="mb-0" style="padding-left: 20px; margin-top: 10px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <div class="card" style="background-color: var(--bg);">
        <h3 class="card-title">Instructions</h3>
        <ol style="padding-left: 20px; color: var(--muted);">
            <li>Download the template file. This ensures you have all required columns.
                <br>
                <a href="{{ route('edc.admins.bulk.add.template') }}" class="btn btn-secondary mt-2">Download User Template</a>
            </li>
            <li>Fill in the data for each user. Columns marked with `*` in the template are required.</li>
            <li>The `role` must be one of the following exact values: `project_admin`, `project_manager`, `project_supervisor`, `ministry_admin`, `ministry_manager`, `supervisor`, `admin`.</li>
            <li>For **Project Admins**: The `isp_name` column is required. The ISP must already exist in the system.</li>
            <li>For **Managers & Supervisors**: The `creator_username` column is required. This should be the username of the Project Admin or Ministry Admin who is creating them.</li>
            <li>Save the file as a `.csv` or `.xlsx` file and upload it below.</li>
        </ol>
    </div>

    <form action="{{ route('edc.admins.bulk.add.handle') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-section-header" style="margin-top:30px"><h3>Upload User File</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-6">
                <label for="file" class="required">Select CSV or Excel File</label>
                <input type="file" id="file" name="file" class="form-control" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-create">Upload and Import Users</button>
            <a href="{{ route('edc.admins.index') }}" class="btn btn-reset">Cancel</a>
        </div>
    </form>
</div>
@endsection