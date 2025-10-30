@extends('edcpanel.layouts.edc')

@section('title', 'Edit Admin')
@section('breadcrumb', 'Admins > Edit > ' . $user->name)

@section('content')
    <div class="card">
        <div class="page-main-title text-center">Edit Admin Information</div>

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('edc.admins.update', $user) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT') {{-- Important for updates --}}

            <div class="form-section-header"><h3>Manager Information</h3></div>
            <div class="form-content-grid">
                {{-- Name --}}
                <div class="form-group col-span-2">
                    <label for="name" class="required">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                {{-- Username (Read-only is often a good practice) --}}
                <div class="form-group col-span-2">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" readonly style="background-color: #eee;">
                </div>
                {{-- Mobile Number --}}
                <div class="form-group col-span-2">
                    <label for="mobile_number" class="required">Mobile Number</label>
                    <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number', $user->mobile_number) }}" required>
                </div>
                {{-- Whatsapp Number --}}
                <div class="form-group col-span-3">
                    <label for="whatsapp_number" class="required">Whatsapp Number</label>
                    <input type="tel" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $user->whatsapp_number) }}" required>
                </div>
                {{-- Email Address --}}
                <div class="form-group col-span-3">
                    <label for="email" class="required">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                {{-- Password --}}
                <div class="form-group col-span-2">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" placeholder="Leave blank to keep current">
                </div>
                {{-- Role --}}
                <div class="form-group col-span-2">
                    <label for="role-select" class="required">Role</label>
                    <select name="role" id="role-select" required>
                        @foreach($roles as $r)
                            <option value="{{ $r }}" @selected(old('role', $user->getRoleNames()->first()) === $r)>{{ ucfirst(str_replace('_',' ',$r)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-section-header" style="margin-top:30px"><h3>Address Information</h3></div>
            <div class="form-content-grid">
                <div class="form-group col-span-2">
                    <label for="division" class="required">Division</label>
                    <input type="text" id="division" name="division" value="{{ old('division', $user->division) }}">
                </div>
                <div class="form-group col-span-2">
                    <label for="district" class="required">District</label>
                    <input type="text" id="district" name="district" value="{{ old('district', $user->district) }}">
                </div>
                <div class="form-group col-span-2">
                    <label for="upazila" class="required">Upazila</label>
                    <input type="text" id="upazila" name="upazila" value="{{ old('upazila', $user->upazila) }}">
                </div>
                <div class="form-group col-span-2">
                    <label for="union" class="required">Union</label>
                    <input type="text" id="union" name="union" value="{{ old('union', $user->union) }}">
                </div>
                <div class="form-group col-span-2">
                    <label for="village" class="required">Village</label>
                    <input type="text" id="village" name="village" value="{{ old('village', $user->village) }}">
                </div>
                <div class="form-group col-span-2">
                    <label for="address_direction" class="required">Address Direction</label>
                    <input type="text" id="address_direction" name="address_direction" value="{{ old('address_direction', $user->address_direction) }}">
                </div>
                <div class="form-group col-span-3">
                    <label for="latitude" class="required">Latitude</label>
                    <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $user->latitude) }}">
                </div>
                <div class="form-group col-span-3">
                    <label for="longitude" class="required">Longitude</label>
                    <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $user->longitude) }}">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-create">Update</button>
                <a href="{{ route('edc.admins.show', $user) }}" class="btn btn-reset">Cancel</a>
            </div>
        </form>
    </div>
@endsection
