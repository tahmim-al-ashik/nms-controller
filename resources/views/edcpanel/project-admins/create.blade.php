@extends('edcpanel.layouts.edc')

@section('title','Create Project - EDC')
@section('breadcrumb') Project Admins > Create Project @endsection

@section('content')
<div class="card">
    <div class="page-main-title text-center">Add Project</div>

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0" style="padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('edc.project-admins.store') }}" method="POST" autocomplete="off">
        @csrf
        {{-- Project Information --}}
        <div class="form-section-header"><h3>Project Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2"><label for="project_name" class="required">Project Name</label><input type="text" name="project_name" id="project_name" value="{{ old('project_name') }}" required></div>
            <div class="form-group col-span-2"><label for="username" class="required">Username</label><input type="text" name="username" id="username" value="{{ old('username') }}" required></div>
            <div class="form-group col-span-2"><label for="mobile_number" class="required">Mobile Number</label><input type="tel" name="mobile_number" id="mobile_number" value="{{ old('mobile_number') }}" required></div>
            <div class="form-group col-span-2"><label for="whatsapp_number" class="required">Whatsapp Number</label><input type="tel" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number') }}" required></div>
            <div class="form-group col-span-2"><label for="email" class="required">Email Address</label><input type="email" name="email" id="email" value="{{ old('email') }}" required></div>
            <div class="form-group col-span-2"><label for="installation_cost" class="required">Installation Cost</label><input type="number" name="installation_cost" id="installation_cost" value="{{ old('installation_cost') }}" required></div>
            <div class="form-group col-span-6">
                <label for="isp_id" class="required">Project ISP Name</label>
                <div style="display: flex; gap: 10px;">
                    <select name="isp_id" id="isp_id" required style="flex-grow: 1;">
                        <option value="">Select ISP</option>
                        @foreach($isps as $isp)
                            <option value="{{ $isp->id }}" @selected(old('isp_id') == $isp->id)>{{ $isp->name }}</option>
                        @endforeach
                    </select>
                    <button type="button" id="addIspBtn" class="btn btn-primary" style="flex-shrink: 0;">+</button>
                </div>
            </div>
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
            <div class="form-group col-span-3"><label for="latitude" class="required">Latitude</label><input type="text" name="latitude" id="latitude" value="{{ old('latitude', '23.7798615') }}" required></div>
            <div class="form-group col-span-3"><label for="longitude" class="required">Longitude</label><input type="text" name="longitude" id="longitude" value="{{ old('longitude', '90.4001587') }}" required></div>
        </div>

        {{-- Proprietor Information --}}
        <div class="form-section-header" style="margin-top:30px"><h3>Proprietor Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2"><label for="proprietor_name" class="required">Name</label><input type="text" name="proprietor_name" id="proprietor_name" value="{{ old('proprietor_name') }}" required></div>
            <div class="form-group col-span-2"><label for="proprietor_mobile" class="required">Mobile Number</label><input type="tel" name="proprietor_mobile" id="proprietor_mobile" value="{{ old('proprietor_mobile') }}" required></div>
            <div class="form-group col-span-2"><label for="proprietor_email" class="required">Email Address</label><input type="email" name="proprietor_email" id="proprietor_email" value="{{ old('proprietor_email') }}" required></div>
        </div>
        
        {{-- Bank Information --}}
        <div class="form-section-header" style="margin-top:30px"><h3>Bank Information</h3></div>
        <div class="form-content-grid">
            <div class="form-group col-span-2"><label for="bank_name" class="required">Bank Name</label><input type="text" name="bank_name" id="bank_name" value="{{ old('bank_name') }}" required></div>
            <div class="form-group col-span-2"><label for="bank_account_name" class="required">Account Name</label><input type="text" name="bank_account_name" id="bank_account_name" value="{{ old('bank_account_name') }}" required></div>
            <div class="form-group col-span-2"><label for="bank_account_number" class="required">Account Number</label><input type="text" name="bank_account_number" id="bank_account_number" value="{{ old('bank_account_number') }}" required></div>
            <div class="form-group col-span-6"><label for="bank_branch_address" class="required">Branch Address</label><input type="text" name="bank_branch_address" id="bank_branch_address" value="{{ old('bank_branch_address') }}" required></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-create">Submit</button>
            <button type="reset" class="btn btn-reset">Reset</button>
        </div>
    </form>
</div>

{{-- Add ISP Modal --}}
<div id="ispModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Add New ISP</h4>
            <button type="button" class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <div id="modal-error" class="alert alert-danger" style="display: none;"></div>
            <form id="addIspForm">
                <div class="form-group">
                    <label for="new_isp_name" class="required">ISP Name</label>
                    <input type="text" id="new_isp_name" name="name" required>
                </div>
                <div class="form-actions" style="justify-content: flex-end; border-top: none; padding-top: 1rem;">
                    <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save ISP</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
{{-- Basic Modal CSS --}}
<style>
.modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1050; }
.modal-content { background: var(--card-bg); border-radius: 14px; width: 90%; max-width: 500px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
.modal-header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); }
.modal-header h4 { margin: 0; font-size: 1.25rem; }
.modal-close { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--muted); }
.modal-body { padding: 1.5rem; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('ispModal');
    const addIspBtn = document.getElementById('addIspBtn');
    const closeModalBtns = document.querySelectorAll('.modal-close');
    const ispForm = document.getElementById('addIspForm');
    const ispSelect = document.getElementById('isp_id');
    const modalError = document.getElementById('modal-error');

    addIspBtn.addEventListener('click', () => {
        modal.style.display = 'flex';
    });

    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            modal.style.display = 'none';
            modalError.style.display = 'none';
            ispForm.reset();
        });
    });

    ispForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const ispName = document.getElementById('new_isp_name').value;
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.textContent = 'Saving...';
        modalError.style.display = 'none';
        
        fetch("{{ route('edc.isps.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name: ispName })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const newOption = document.createElement('option');
                newOption.value = data.isp.id;
                newOption.textContent = data.isp.name;
                newOption.selected = true;
                ispSelect.appendChild(newOption);
                modal.style.display = 'none';
                ispForm.reset();
            } else {
                let errorMsg = data.message || 'An unknown error occurred.';
                if(data.errors && data.errors.name){
                    errorMsg = data.errors.name[0];
                }
                modalError.textContent = errorMsg;
                modalError.style.display = 'block';
            }
        })
        .catch(error => {
            modalError.textContent = 'A network error occurred. Please try again.';
            modalError.style.display = 'block';
            console.error('Error:', error);
        })
        .finally(() => {
            submitButton.disabled = false;
            submitButton.textContent = 'Save ISP';
        });
    });
});
</script>
@endpush