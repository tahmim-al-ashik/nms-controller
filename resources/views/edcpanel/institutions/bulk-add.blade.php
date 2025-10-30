@extends('edcpanel.layouts.edc')

@section('title', 'Bulk Add Institutions')
@section('breadcrumb', 'Institutions > Bulk Add')

@section('content')
<div class="card">
    <div class="page-main-title text-center">Bulk Add Institutions via CSV/Excel</div>

    @if(session('success'))
        <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {!! session('error') !!}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <p class="font-weight-bold">Please fix the following errors:</p>
            <ul class="mb-0" style="padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="background-color: var(--bg);">
        <h3 class="card-title">Instructions</h3>
        <ol style="padding-left: 20px; color: var(--muted);">
            <li>Download the template file to ensure you have all the required columns in the correct order.
                <br>
                <a href="{{ route('edc.institutions.bulk.add.template') }}" class="btn btn-secondary mt-2">Download Template</a>
            </li>
            <li>Fill in the data for each institution. Columns marked with an asterisk (*) are required.</li>
            <li>The `ministry_id` column requires the numeric ID of the ministry (e.g., 1, 2, 3), not its name.</li>
            <li>Ensure the `mac_address` and `internet_id` are unique for each row.</li>
            <li>Save the file as a `.csv` or `.xlsx` file.</li>
            <li>Select the file below and click "Upload".</li>
        </ol>
    </div>

    <form action="{{ route('edc.institutions.bulk.add.handle') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-section-header" style="margin-top:30px"><h3>Upload File</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-6">
                <label for="file" class="required">Select CSV or Excel File</label>
                <input type="file" id="file" name="file" class="form-control" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-create">Upload and Import</button>
            <a href="{{ route('edc.institutions.index') }}" class="btn btn-reset">Cancel</a>
        </div>
    </form>
</div>
@endsection