@extends('edcpanel.layouts.edc')

@section('title', 'Add Admin')
@section('breadcrumb', 'Admins > Add Admin')

@section('content')
    <div class="card">
        <div class="page-main-title text-center">Add Admin</div>

        @if($errors->any())
            <div class="alert alert-danger mb-4" style="background-color: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px;">
                <ul class="mb-0" style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('edc.admins.store') }}" method="POST" autocomplete="off">
            @csrf
            <div class="form-section-header"><h3>User Information</h3></div>
            <div class="form-content-grid">
                {{-- Name --}}
                <div class="form-group col-span-2">
                    <label for="name" class="required">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Full Name" required>
                </div>
                {{-- Username --}}
                <div class="form-group col-span-2">
                    <label for="username" class="required">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Username" required>
                </div>
                {{-- Mobile Number --}}
                <div class="form-group col-span-2">
                    <label for="mobile_number" class="required">Mobile Number</label>
                    <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" placeholder="Mobile Number" required>
                </div>
                {{-- Whatsapp Number --}}
                <div class="form-group col-span-3">
                    <label for="whatsapp_number" class="required">Whatsapp Number</label>
                    <input type="tel" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="Whatsapp Number" required>
                </div>
                {{-- Email Address --}}
                <div class="form-group col-span-3">
                    <label for="email" class="required">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
                </div>
                {{-- Password --}}
                <div class="form-group col-span-2">
                    <label for="password" class="required">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                {{-- Role --}}
                <div class="form-group col-span-2">
                    <label for="role-select" class="required">Role</label>
                    <select name="role" id="role-select" required>
                        <option value="">Select a role...</option>
                        @foreach($roles as $r)
                            <option value="{{ $r }}" @selected(old('role') === $r)>{{ ucfirst(str_replace('_',' ',$r)) }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- ISP (Conditional) --}}
                <div class="form-group col-span-2" id="isp-field-container" style="display: none;">
                    <label for="isp_id" class="required">ISP Name</label>
                    <select id="isp_id" name="isp_id">
                        <option value="">Select an ISP...</option>
                        @foreach ($isps as $isp)
                            <option value="{{ $isp->id }}" @selected(old('isp_id') == $isp->id)>{{ $isp->name }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Ministries (Multi-select) --}}
                <div class="form-group col-span-6">
                    <label for="ministries">Ministries (Optional, can select multiple)</label>
                    <select name="ministries[]" id="ministries" multiple style="height: 150px;">
                        @foreach($ministries as $m)
                            <option value="{{ $m->id }}" @selected(collect(old('ministries',[]))->contains($m->id))>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-section-header" style="margin-top:30px"><h3>Address Information</h3></div>
            <div class="form-content-grid">
                <div class="form-group col-span-2">
                    <label for="division" class="required">Division</label>
                    <input type="text" id="division" name="division" value="{{ old('division') }}" placeholder="e.g., Dhaka">
                </div>
                <div class="form-group col-span-2">
                    <label for="district" class="required">District</label>
                    <input type="text" id="district" name="district" value="{{ old('district') }}" placeholder="e.g., Gazipur">
                </div>
                <div class="form-group col-span-2">
                    <label for="upazila" class="required">Upazila</label>
                    <input type="text" id="upazila" name="upazila" value="{{ old('upazila') }}" placeholder="e.g., Sreepur">
                </div>
                <div class="form-group col-span-2">
                    <label for="union" class="required">Union</label>
                    <input type="text" id="union" name="union" value="{{ old('union') }}" placeholder="e.g., Telihati">
                </div>
                <div class="form-group col-span-2">
                    <label for="village" class="required">Village</label>
                    <input type="text" id="village" name="village" value="{{ old('village') }}" placeholder="e.g., Mulaid">
                </div>
                <div class="form-group col-span-2">
                    <label for="address_direction" class="required">Address Direction</label>
                    <input type="text" id="address_direction" name="address_direction" value="{{ old('address_direction') }}" placeholder="Enter Address Direction">
                </div>
                <div class="form-group col-span-3">
                    <label for="latitude" class="required">Latitude</label>
                    <input type="text" id="latitude" name="latitude" value="{{ old('latitude', '23.75934333') }}">
                </div>
                <div class="form-group col-span-3">
                    <label for="longitude" class="required">Longitude</label>
                    <input type="text" id="longitude" name="longitude" value="{{ old('longitude', '90.44257188') }}">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-create">Create</button>
                <button type="reset" class="btn btn-reset">Reset</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleSelect = document.getElementById('role-select');
            const ispContainer = document.getElementById('isp-field-container');
            const ispSelect = document.getElementById('isp_id');

            function toggleIspField() {
                // Show the ISP field only if 'project_admin' is selected
                if (roleSelect.value === 'project_admin') {
                    ispContainer.style.display = 'block';
                    ispSelect.setAttribute('required', 'required');
                } else {
                    ispContainer.style.display = 'none';
                    ispSelect.removeAttribute('required');
                    ispSelect.value = ''; // Clear selection when hidden
                }
            }

            // Run on page load to check for old() values from validation errors
            toggleIspField();

            // Add event listener to run when the role is changed
            roleSelect.addEventListener('change', toggleIspField);
        });
    </script>
@endpush
