@extends('edcpanel.layouts.edc')

@section('title', 'Add Institution')
@section('breadcrumb') Institutions > Add Institution @endsection

@section('content')
<div class="card">
    {{-- CORRECTED: The title is now conditional --}}
    <div class="page-main-title text-center">
        @if($ministry)
            Add Institution for {{ $ministry->name }}
        @else
            Add Institution
        @endif
    </div>

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0" style="padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('edc.institutions.store') }}" method="POST" autocomplete="off">
        @csrf

        {{-- Institute Information --}}
        <div class="form-section-header"><h3>Institute Information</h3></div>
        <div class="form-content-grid">

            {{-- CORRECTED: This section is now conditional based on whether a ministry was pre-selected --}}
            <div class="form-group col-span-2">
                <label for="ministry_id" class="required">Institution Type</label>
                @if($ministry)
                    {{-- If coming from a specific ministry link, show its name as a read-only field --}}
                    <input type="text" value="{{ $ministry->name }}" readonly disabled style="background-color: #e9ecef;">
                    <input type="hidden" name="ministry_id" value="{{ $ministry->id }}">
                @else
                    {{-- If coming from the main "Add" button, show a dropdown to choose --}}
                    <select name="ministry_id" id="ministry_id" required>
                        <option value="">Select a Ministry...</option>
                        @foreach($ministries as $m)
                            <option value="{{ $m->id }}" @selected(old('ministry_id') == $m->id)>{{ $m->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="form-group col-span-2"><label for="institution_name" class="required">Institution Name</label><input type="text" name="institution_name" id="institution_name" value="{{ old('institution_name') }}" required></div>
            <div class="form-group col-span-2"><label for="internet_id" class="required">Internet ID</label><input type="text" name="internet_id" id="internet_id" value="{{ old('internet_id') }}" required></div>
            <div class="form-group col-span-2"><label for="email">Email Address (Optional)</label><input type="email" name="email" id="email" value="{{ old('email') }}"></div>
            <div class="form-group col-span-2"><label for="connection_code" class="required">Connection Code</label><input type="text" name="connection_code" id="connection_code" value="{{ old('connection_code') }}" required></div>
            <div class="form-group col-span-2"><label for="edc_book_sl_no">EDC Book SL No. (Optional)</label><input type="text" name="edc_book_sl_no" id="edc_book_sl_no" value="{{ old('edc_book_sl_no') }}"></div>
            <div class="form-group col-span-2"><label for="pop_code" class="required">POP Code</label><input type="text" name="pop_code" id="pop_code" value="{{ old('pop_code') }}" required></div>
            <div class="form-group col-span-2"><label for="has_electricity" class="required">Electricity</label><select name="has_electricity" id="has_electricity" required><option value="1" @selected(old('has_electricity', '1') == '1')>Yes</option><option value="0" @selected(old('has_electricity') == '0')>No</option></select></div>
            <div class="form-group col-span-2"><label for="emis_code">EMIS Code (Optional)</label><input type="text" name="emis_code" id="emis_code" value="{{ old('emis_code') }}"></div>
            <div class="form-group col-span-6"><label for="activation_date" class="required">Activation Date</label><input type="datetime-local" name="activation_date" id="activation_date" value="{{ old('activation_date') }}" required></div>
        </div>

        {{-- Contact Person Information --}}
        <div class="form-section-header" style="margin-top:30px"><h3>Contact Person Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-3"><label for="head_name" class="required">Institution Head Name</label><input type="text" name="head_name" id="head_name" value="{{ old('head_name') }}" required></div>
            <div class="form-group col-span-3"><label for="head_mobile" class="required">Institution Head Mobile</label><input type="tel" name="head_mobile" id="head_mobile" value="{{ old('head_mobile') }}" required></div>
            <div class="form-group col-span-3"><label for="assistant_name">Assistant Name (Optional)</label><input type="text" name="assistant_name" id="assistant_name" value="{{ old('assistant_name') }}"></div>
            <div class="form-group col-span-3"><label for="assistant_mobile">Assistant Mobile (Optional)</label><input type="tel" name="assistant_mobile" id="assistant_mobile" value="{{ old('assistant_mobile') }}"></div>
        </div>

        {{-- Address Information --}}
        <div class="form-section-header" style="margin-top:30px"><h3>Address Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2"><label for="division" class="required">Division</label><select name="division" id="division" required><option value="">Select One</option>@foreach($divisions as $d)<option value="{{ $d->name }}" @selected(old('division') == $d->name)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="form-group col-span-2"><label for="district" class="required">District</label><select name="district" id="district" required><option value="">Select One</option>@foreach($districts as $d)<option value="{{ $d->name }}" @selected(old('district') == $d->name)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="form-group col-span-2"><label for="upazila" class="required">Upazila</label><select name="upazila" id="upazila" required><option value="">Select One</option>@foreach($upazilas as $u)<option value="{{ $u->name }}" @selected(old('upazila') == $u->name)>{{ $u->name }}</option>@endforeach</select></div>
            <div class="form-group col-span-2"><label for="union" class="required">Union</label><select name="union" id="union" required><option value="">Select One</option>@foreach($unions as $u)<option value="{{ $u->name }}" @selected(old('union') == $u->name)>{{ $u->name }}</option>@endforeach</select></div>
            <div class="form-group col-span-2"><label for="village" class="required">Village</label><input type="text" name="village" id="village" value="{{ old('village') }}" required></div>
            <div class="form-group col-span-2"><label for="address_direction" class="required">Address Direction</label><input type="text" name="address_direction" id="address_direction" value="{{ old('address_direction') }}" required></div>
            <div class="form-group col-span-3"><label for="latitude" class="required">Latitude</label><input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}" required></div>
            <div class="form-group col-span-3"><label for="longitude" class="required">Longitude</label><input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}" required></div>
        </div>

        {{-- ONU & Router Information --}}
        <div class="form-section-header" style="margin-top:30px"><h3>ONU & Router Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2"><label for="mac_address" class="required">Router Login MAC</label><input type="text" name="mac_address" id="mac_address" value="{{ old('mac_address') }}" required></div>
            <div class="form-group col-span-2"><label for="gateway">Gateway</label><input type="text" name="gateway" id="gateway" value="{{ old('gateway') }}"></div>
            <div class="form-group col-span-2"><label for="subnet_mask">Subnet Mask</label><input type="text" name="subnet_mask" id="subnet_mask" value="{{ old('subnet_mask') }}"></div>
            <div class="form-group col-span-2"><label for="dns_primary">DNSv4 (Primary)</label><input type="text" name="dns_primary" id="dns_primary" value="{{ old('dns_primary') }}"></div>
            <div class="form-group col-span-2"><label for="dns_secondary">DNSv4 (Secondary)</label><input type="text" name="dns_secondary" id="dns_secondary" value="{{ old('dns_secondary') }}"></div>
            <div class="form-group col-span-2"><label for="ipv4_address">IPv4 IP</label><input type="text" name="ipv4_address" id="ipv4_address" value="{{ old('ipv4_address') }}"></div>
            <div class="form-group col-span-2"><label for="icmp_enabled" class="required">ICMP Enabled</label><select name="icmp_enabled" id="icmp_enabled" required><option value="1" @selected(old('icmp_enabled', '1') == '1')>Yes</option><option value="0" @selected(old('icmp_enabled') == '0')>No</option></select></div>
            <div class="form-group col-span-2"><label for="router_model">Router Model</label><input type="text" name="router_model" id="router_model" value="{{ old('router_model') }}"></div>
            <div class="form-group col-span-2"><label for="tj_box_quantity">TJ Box Quantity</label><input type="number" name="tj_box_quantity" id="tj_box_quantity" value="{{ old('tj_box_quantity') }}"></div>
            <div class="form-group col-span-2"><label for="tj_box_remarks">TJ Box Remarks</label><input type="text" name="tj_box_remarks" id="tj_box_remarks" value="{{ old('tj_box_remarks') }}"></div>
            <div class="form-group col-span-2"><label for="patch_cord_quantity">Patch Cord Quantity</label><input type="number" name="patch_cord_quantity" id="patch_cord_quantity" value="{{ old('patch_cord_quantity') }}"></div>
            <div class="form-group col-span-2"><label for="patch_cord_remarks">Patch Cord Remarks</label><input type="text" name="patch_cord_remarks" id="patch_cord_remarks" value="{{ old('patch_cord_remarks') }}"></div>
            <div class="form-group col-span-6"><label for="other_remarks">Other Remarks</label><textarea name="other_remarks" id="other_remarks" rows="2">{{ old('other_remarks') }}</textarea></div>
        </div>

        {{-- ONU & Router Information --}}
        <div class="form-section-header" style="margin-top:30px"><h3>ONU & Router Information</h3></div>
        <div class="form-content-grid">
             <div class="form-group col-span-6"><label for="comments">Comments</label><textarea name="comments" id="comments" rows="3">{{ old('comments') }}</textarea></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-create">Create</button>
            <button type="reset" class="btn btn-reset">Reset</button>
        </div>
    </form>
</div>
@endsection
