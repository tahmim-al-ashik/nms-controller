@extends('edcpanel.layouts.edc')
@section('title', 'Add Router')
@section('breadcrumb', 'Add Router for ' . $ministry->name)

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Router Information for {{ $ministry->name }}</h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('edc.routers.store') }}" method="POST">
                @csrf
                <input type="hidden" name="ministry_id" value="{{ $ministry->id }}">

                <div class="row">
                    {{-- Manager Selector --}}
                    <div class="col-md-12 mb-3">
                        <label for="manager_id" class="form-label">Select Manager <span class="text-danger">*</span></label>
                        <select class="form-select" id="manager_id" name="manager_id" required>
                            <option value="">-- Choose a manager --</option>
                            @forelse($managers as $manager)
                                <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                                    {{ $manager->name }} ({{ $manager->username }})
                                </option>
                            @empty
                                <option value="" disabled>No managers found. Please create one first.</option>
                            @endforelse
                        </select>
                    </div>

                    {{-- Router Login MAC --}}
                    <div class="col-md-4 mb-3">
                        <label for="mac_address" class="form-label">Router Login MAC <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mac_address" name="mac_address" value="{{ old('mac_address') }}" placeholder="Enter Router Login MAC" required>
                    </div>

                    {{-- Gateway --}}
                    <div class="col-md-4 mb-3">
                        <label for="gateway" class="form-label">Gateway</label>
                        <input type="text" class="form-control" id="gateway" name="gateway" value="{{ old('gateway') }}" placeholder="Enter Gateway">
                    </div>

                    {{-- Subnet Mask --}}
                    <div class="col-md-4 mb-3">
                        <label for="subnet_mask" class="form-label">Subnet Mask</label>
                        <input type="text" class="form-control" id="subnet_mask" name="subnet_mask" value="{{ old('subnet_mask') }}" placeholder="Enter Subnet Mask">
                    </div>

                    {{-- DNS (Primary) --}}
                    <div class="col-md-4 mb-3">
                        <label for="dns_primary" class="form-label">DNSv4 (Primary)</label>
                        <input type="text" class="form-control" id="dns_primary" name="dns_primary" value="{{ old('dns_primary') }}" placeholder="Enter DNSv4 (Primary)">
                    </div>

                    {{-- DNS (Secondary) --}}
                    <div class="col-md-4 mb-3">
                        <label for="dns_secondary" class="form-label">DNSv4 (Secondary)</label>
                        <input type="text" class="form-control" id="dns_secondary" name="dns_secondary" value="{{ old('dns_secondary') }}" placeholder="Enter DNSv4 (Secondary)">
                    </div>

                    {{-- IPv4 IP --}}
                    <div class="col-md-4 mb-3">
                        <label for="ipv4_address" class="form-label">IPv4 IP</label>
                        <input type="text" class="form-control" id="ipv4_address" name="ipv4_address" value="{{ old('ipv4_address') }}" placeholder="Enter IPv4 IP">
                    </div>

                    {{-- ICMP Enabled --}}
                    <div class="col-md-4 mb-3">
                        <label for="icmp_enabled" class="form-label">ICMP Enabled <span class="text-danger">*</span></label>
                        <select class="form-select" id="icmp_enabled" name="icmp_enabled" required>
                            <option value="1" {{ old('icmp_enabled', '1') == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ old('icmp_enabled') == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>

                    {{-- Router Model --}}
                    <div class="col-md-4 mb-3">
                        <label for="router_model" class="form-label">Router Model</label>
                        <input type="text" class="form-control" id="router_model" name="router_model" value="{{ old('router_model') }}" placeholder="Enter Router Model">
                    </div>

                    {{-- TJ Box Quantity --}}
                    <div class="col-md-4 mb-3">
                        <label for="tj_box_quantity" class="form-label">TJ Box Quantity</label>
                        <input type="number" class="form-control" id="tj_box_quantity" name="tj_box_quantity" value="{{ old('tj_box_quantity') }}" placeholder="Enter Quantity">
                    </div>

                    {{-- TJ Box Remarks --}}
                    <div class="col-md-6 mb-3">
                        <label for="tj_box_remarks" class="form-label">TJ Box Remarks</label>
                        <textarea class="form-control" id="tj_box_remarks" name="tj_box_remarks" rows="2">{{ old('tj_box_remarks') }}</textarea>
                    </div>

                    {{-- Patch Cord Quantity --}}
                    <div class="col-md-6 mb-3">
                        <label for="patch_cord_quantity" class="form-label">Patch Cord Quantity</label>
                        <input type="number" class="form-control" id="patch_cord_quantity" name="patch_cord_quantity" value="{{ old('patch_cord_quantity') }}" placeholder="Enter Quantity">
                    </div>

                    {{-- Patch Cord Remarks --}}
                    <div class="col-md-6 mb-3">
                        <label for="patch_cord_remarks" class="form-label">Patch Cord Remarks</label>
                        <textarea class="form-control" id="patch_cord_remarks" name="patch_cord_remarks" rows="2">{{ old('patch_cord_remarks') }}</textarea>
                    </div>

                    {{-- Other Remarks --}}
                    <div class="col-md-6 mb-3">
                        <label for="other_remarks" class="form-label">Other Remarks</label>
                        <textarea class="form-control" id="other_remarks" name="other_remarks" rows="2">{{ old('other_remarks') }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Add Router</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

