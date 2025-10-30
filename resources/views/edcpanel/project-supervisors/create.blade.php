@extends('edcpanel.layouts.edc')

@section('title','Add Supervisor - EDC')
@section('breadcrumb') Project Supervisors > Add Supervisor @endsection

@section('content')
<div class="card">
    <div class="page-main-title text-center">Add Supervisor</div>

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0" style="padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('edc.project-supervisors.store') }}" method="POST" autocomplete="off">
        @csrf
        <div class="form-section-header"><h3>Supervisor Information</h3></div>
        <div class="form-content-grid">
            
            {{-- Conditional Project Admin Field --}}
            <div class="form-group col-span-6">
                <label for="project_admin_id" class="required">Project Name (Assigned By)</label>

                @if(auth()->user()->hasRole('super_admin'))
                    {{-- Super Admin sees a dropdown to choose the Project Admin --}}
                    <select name="project_admin_id" id="project_admin_id" required>
                        <option value="">Select a Project Admin...</option>
                        @foreach($projectAdmins as $admin)
                            <option value="{{ $admin->id }}" @selected(old('project_admin_id') == $admin->id)>
                                {{ $admin->name }} ({{ $admin->isp->name ?? 'No ISP' }})
                            </option>
                        @endforeach
                    </select>
                @else
                    {{-- Project Admin sees their own name as a fixed, read-only field --}}
                    <input type="text" class="form-control"
                           value="{{ auth()->user()->name }} ({{ auth()->user()->isp?->name ?? 'No ISP' }})"
                           readonly disabled style="background-color: #e9ecef; cursor: not-allowed;">
                    {{-- A hidden input is sent with the form to identify the creator --}}
                    <input type="hidden" name="project_admin_id" value="{{ auth()->id() }}">
                @endif
            </div>

            <div class="form-group col-span-2">
                <label for="name" class="required">Supervisor Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Supervisor Name" required>
            </div>
            <div class="form-group col-span-2">
                <label for="username" class="required">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Username" required>
            </div>
             <div class="form-group col-span-2">
                <label for="password" class="required">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter a secure password" required>
            </div>
            <div class="form-group col-span-3">
                <label for="mobile_number" class="required">Mobile Number</label>
                <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="Mobile Number" required>
            </div>
            <div class="form-group col-span-3">
                <label for="whatsapp_number" class="required">Whatsapp Number</label>
                <input type="tel" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="Whatsapp Number" required>
            </div>
            <div class="form-group col-span-6">
                <label for="email" class="required">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
            </div>
        </div>

        <div class="form-section-header" style="margin-top:30px"><h3>Address Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2">
                <label for="division" class="required">Division</label>
                <select name="division" id="division" required>
                    <option value="">Select One</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->name }}" @selected(old('division') == $division->name)>{{ $division->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-span-2">
                <label for="district" class="required">District</label>
                <select name="district" id="district" required>
                     <option value="">Select One</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->name }}" @selected(old('district') == $district->name)>{{ $district->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-span-2">
                <label for="upazila" class="required">Upazila</label>
                <select name="upazila" id="upazila" required>
                     <option value="">Select One</option>
                    @foreach($upazilas as $upazila)
                        <option value="{{ $upazila->name }}" @selected(old('upazila') == $upazila->name)>{{ $upazila->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-span-2">
                <label for="union" class="required">Union</label>
                <select name="union" id="union" required>
                    <option value="">Select One</option>
                    @foreach($unions as $union)
                        <option value="{{ $union->name }}" @selected(old('union') == $union->name)>{{ $union->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-span-2">
                <label for="village" class="required">Village</label>
                <input type="text" id="village" name="village" value="{{ old('village') }}" placeholder="Enter Village Name" required>
            </div>
            <div class="form-group col-span-2">
                <label for="address_direction" class="required">Address Direction</label>
                <input type="text" id="address_direction" name="address_direction" value="{{ old('address_direction') }}" placeholder="Enter address direction" required>
            </div>
            <div class="form-group col-span-3">
                <label for="latitude" class="required">Latitude</label>
                <input type="text" name="latitude" id="latitude" value="{{ old('latitude', '23.7798615') }}" required>
            </div>
            <div class="form-group col-span-3">
                <label for="longitude" class="required">Longitude</label>
                <input type="text" name="longitude" id="longitude" value="{{ old('longitude', '90.4001587') }}" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-create">Submit</button>
            <button type="reset" class="btn btn-reset">Reset</button>
        </div>
    </form>
</div>
@endsection
