@extends('edcpanel.layouts.edc')

@section('title','Add Supervisor - EDC')
@section('breadcrumb') Supervisors &nbsp;>&nbsp; Add @endsection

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

    {{-- CORRECTED: The form action now points to the correct 'store' route and method is POST --}}
    <form action="{{ route('edc.supervisors.store') }}" method="POST" autocomplete="off">
        @csrf
        <div class="form-section-header"><h3>Institute Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2">
                <label for="supervisor_name" class="required">Supervisor Name</label>
                <input type="text" id="supervisor_name" name="supervisor_name" value="{{ old('supervisor_name') }}" placeholder="Supervisor Name" required>
            </div>
            <div class="form-group col-span-2">
                <label for="username" class="required">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Username" required>
            </div>
            <div class="form-group col-span-2">
                <label for="mobile_number" class="required">Mobile Number</label>
                <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="Mobile Number" required>
            </div>
            <div class="form-group col-span-2">
                <label for="whatsapp_number" class="required">Whatsapp Number</label>
                <input type="tel" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="Whatsapp Number" required>
            </div>
            <div class="form-group col-span-2">
                <label for="email" class="required">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
            </div>
            <div class="form-group col-span-2">
                <label for="password" class="required">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter a secure password" required>
            </div>
        </div>

        <div class="form-section-header" style="margin-top:30px"><h3>Address Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2">
                <label for="division" class="required">Division</label>
                {{-- Dropdowns are now populated from the controller --}}
                <select id="division" name="division" required>
                    <option value="">Select One</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->name }}" @selected(old('division') == $division->name)>{{ $division->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-span-2">
                <label for="district" class="required">District</label>
                <select id="district" name="district" required>
                    <option value="">Select One</option>
                    @foreach($districts as $district)
                        <option value="{{ $district->name }}" @selected(old('district') == $district->name)>{{ $district->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-span-2">
                <label for="upazila" class="required">Upazila</label>
                <select id="upazila" name="upazila" required>
                    <option value="">Select One</option>
                    @foreach($upazilas as $upazila)
                        <option value="{{ $upazila->name }}" @selected(old('upazila') == $upazila->name)>{{ $upazila->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-span-2">
                <label for="union" class="required">Union</label>
                <select id="union" name="union" required>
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
                <input type="text" id="address_direction" name="address_direction" value="{{ old('address_direction') }}" placeholder="Enter Address Direction" required>
            </div>
            <div class="form-group col-span-3">
                <label for="latitude" class="required">Latitude</label>
                <input type="text" id="latitude" name="latitude" value="{{ old('latitude', '23.7798615') }}" required>
            </div>
            <div class="form-group col-span-3">
                <label for="longitude" class="required">Longitude</label>
                <input type="text" id="longitude" name="longitude" value="{{ old('longitude', '90.4001587') }}" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-create">Create</button>
            <button type="reset" class="btn btn-reset">Reset</button>
        </div>
    </form>
</div>
@endsection

