@extends('edcpanel.layouts.edc')

@section('title','Add Manager - EDC')
@section('breadcrumb') Ministry Managers > Add Manager @endsection

@section('content')
<div class="card">
    <div class="page-main-title text-center">Add Manager</div>

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0" style="padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('edc.ministry-managers.store') }}" method="POST" autocomplete="off">
        @csrf
        <div class="form-section-header"><h3>Manager Information</h3></div>
        <div class="form-content-grid">
            
            {{-- Conditional Logic for Admin Selection --}}
            @if(auth()->user()->hasRole('super_admin'))
                <div class="form-group col-span-2">
                    <label for="project_admin_id" class="required">Project Admin</label>
                    <select id="project_admin_id" name="project_admin_selector" required> {{-- Name is changed to avoid submission --}}
                        <option value="">Select Project Admin...</option>
                        @foreach($projectAdmins as $admin)
                            <option value="{{ $admin->id }}" @selected(old('project_admin_id') == $admin->id)>
                                {{ $admin->name }} ({{ $admin->isp->name ?? 'No ISP' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-span-2">
                    <label for="created_by_user_id" class="required">Ministry Admin</label>
                    <select name="created_by_user_id" id="created_by_user_id" required disabled>
                        <option value="">Select a Project Admin first...</option>
                    </select>
                </div>
            @else {{-- If logged-in user is a Ministry Admin --}}
                <div class="form-group col-span-4">
                     <label for="created_by_user_id" class="required">Created By (Ministry Admin)</label>
                     <input type="text" value="{{ auth()->user()->name }}" readonly disabled style="background-color: #e9ecef;">
                     <input type="hidden" name="created_by_user_id" value="{{ auth()->id() }}">
                </div>
            @endif

            <div class="form-group col-span-2">
                <label for="assigned_ministries" class="required">Assign Ministry</label>
                <select name="assigned_ministries[]" id="assigned_ministries" multiple required style="height: 100px;">
                    @foreach($ministries as $ministry)
                        <option value="{{ $ministry->id }}" @selected(in_array($ministry->id, old('assigned_ministries', [])))>{{ $ministry->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group col-span-2"><label for="name" class="required">Manager Name</label><input type="text" name="name" id="name" value="{{ old('name') }}" required></div>
            <div class="form-group col-span-2"><label for="username" class="required">Username</label><input type="text" name="username" id="username" value="{{ old('username') }}" required></div>
            <div class="form-group col-span-2"><label for="password" class="required">Password</label><input type="password" name="password" id="password" required></div>
            <div class="form-group col-span-3"><label for="mobile_number" class="required">Mobile Number</label><input type="tel" name="mobile_number" id="mobile_number" value="{{ old('mobile_number') }}" required></div>
            <div class="form-group col-span-3"><label for="whatsapp_number" class="required">Whatsapp Number</label><input type="tel" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number') }}" required></div>
            <div class="form-group col-span-6"><label for="email" class="required">Email Address</label><input type="email" name="email" id="email" value="{{ old('email') }}" required></div>
        </div>

        <div class="form-section-header" style="margin-top:30px"><h3>Address Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2"><label for="division" class="required">Division</label><select name="division" id="division" required><option value="">Select One</option>@foreach($divisions as $d)<option value="{{ $d->name }}" @selected(old('division') == $d->name)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="form-group col-span-2"><label for="district" class="required">District</label><select name="district" id="district" required><option value="">Select One</option>@foreach($districts as $d)<option value="{{ $d->name }}" @selected(old('district') == $d->name)>{{ $d->name }}</option>@endforeach</select></div>
            <div class="form-group col-span-2"><label for="upazila" class="required">Upazila</label><select name="upazila" id="upazila" required><option value="">Select One</option>@foreach($upazilas as $u)<option value="{{ $u->name }}" @selected(old('upazila') == $u->name)>{{ $u->name }}</option>@endforeach</select></div>
            <div class="form-group col-span-2"><label for="union" class="required">Union</label><select name="union" id="union" required><option value="">Select One</option>@foreach($unions as $u)<option value="{{ $u->name }}" @selected(old('union') == $u->name)>{{ $u->name }}</option>@endforeach</select></div>
            <div class="form-group col-span-2"><label for="village" class="required">Village</label><input type="text" name="village" id="village" value="{{ old('village') }}" required></div>
            <div class="form-group col-span-2"><label for="address_direction" class="required">Address Direction</label><input type="text" name="address_direction" id="address_direction" value="{{ old('address_direction') }}" required></div>
            <div class="form-group col-span-3"><label for="latitude" class="required">Latitude</label><input type="text" name="latitude" id="latitude" value="{{ old('latitude', '23.72765678711224') }}" required></div>
            <div class="form-group col-span-3"><label for="longitude" class="required">Longitude</label><input type="text" name="longitude" id="longitude" value="{{ old('longitude', '90.41054704341354') }}" required></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-create">Submit</button>
            <button type="reset" class="btn btn-reset">Reset</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const projectAdminSelect = document.getElementById('project_admin_id');
    const ministryAdminSelect = document.getElementById('created_by_user_id');

    // This script only runs if the projectAdminSelect dropdown exists (i.e., for Super Admins)
    if (projectAdminSelect) {
        projectAdminSelect.addEventListener('change', function() {
            const projectAdminId = this.value;
            
            ministryAdminSelect.innerHTML = '<option value="">Loading...</option>';
            ministryAdminSelect.disabled = true;

            if (!projectAdminId) {
                ministryAdminSelect.innerHTML = '<option value="">Select a Project Admin first</option>';
                return;
            }
            
            // Construct the URL using the named route and the selected ID
            let url = "{{ route('edc.ministry-managers.get-by-project-admin', ['projectAdminId' => ':id']) }}";
            url = url.replace(':id', projectAdminId);

            fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                ministryAdminSelect.innerHTML = '<option value="">Select Ministry Admin...</option>';
                if (data.length > 0) {
                    data.forEach(admin => {
                        const option = new Option(`${admin.name} (${admin.username})`, admin.id);
                        ministryAdminSelect.appendChild(option);
                    });
                } else {
                     ministryAdminSelect.innerHTML = '<option value="">No Ministry Admins found for this project</option>';
                }
                ministryAdminSelect.disabled = false;
            })
            .catch(error => {
                console.error('Error fetching ministry admins:', error);
                ministryAdminSelect.innerHTML = '<option value="">Could not load admins</option>';
            });
        });
    }
});
</script>
@endpush

