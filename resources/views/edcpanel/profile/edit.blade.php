@extends('edcpanel.layouts.edc')

@section('title','Edit Profile - EDC')
@section('breadcrumb') Profile &nbsp;>&nbsp; Edit @endsection

@section('content')
<div class="edit-profile-page">
    <div class="page-header">
        <a href="{{ route('edc.profile.show') }}" class="back-link">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/></svg>
            <span>Back to Profile</span>
        </a>
    </div>

    {{-- Add a section for validation errors --}}
    @if ($errors->any())
        <div class="card" style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; margin-bottom: 20px;">
            <h4 style="margin-top:0">Please fix the following errors:</h4>
            <ul style="margin-bottom:0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('edc.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="card">
          <div class="profile-picture-section">
            <div class="profile-avatar-large">
              <img id="profile-photo" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4a5568&color=fff&size=100" alt="Current profile picture">
            </div>
            <div class="picture-actions">
              <h3 class="card-title-inline">Profile Picture</h3>
              <p class="field-hint">Upload a new photo. We recommend a 200x200px image.</p>
              <div>
                <label for="photo-upload" class="btn btn-secondary">Upload New Photo</label>
                <input type="file" id="photo-upload" name="profile_photo" class="sr-only" accept="image/*">
                <button id="remove-photo" type="button" class="btn-text-danger">Remove</button>
              </div>
            </div>
          </div>
        </div>

        <div class="profile-details-grid">
          <div class="card">
            <h3 class="card-title">Personal Information</h3>
            <div class="form-grid">
              <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
              </div>
              <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
              </div>
              <div class="form-group">
                <label for="mobile_number">Mobile No</label>
                <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number', $user->mobile_number) }}" required>
              </div>
              <div class="form-group">
                <label for="whatsapp_number">Whatsapp No</label>
                <input type="tel" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $user->whatsapp_number) }}" required>
              </div>
            </div>
          </div>

          <div class="card">
            <h3 class="card-title">Residential Address</h3>
            <div class="form-grid">
              <div class="form-group">
                <label for="division">Division</label>
                <input type="text" id="division" name="division" value="{{ old('division', $user->division) }}">
              </div>
              <div class="form-group">
                <label for="district">District</label>
                <input type="text" id="district" name="district" value="{{ old('district', $user->district) }}">
              </div>
              <div class="form-group">
                <label for="upazila">Upazila / Thana</label>
                <input type="text" id="upazila" name="upazila" value="{{ old('upazila', $user->upazila) }}">
              </div>
              <div class="form-group">
                <label for="union">Union / Paurosova</label>
                <input type="text" id="union" name="union" value="{{ old('union', $user->union) }}">
              </div>
              <div class="form-group full-width">
                <label for="address_direction">Address Direction</label>
                <input type="text" id="address_direction" name="address_direction" value="{{ old('address_direction', $user->address_direction) }}">
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <h3 class="card-title">Change Password</h3>
          <p class="field-hint">Leave these fields blank if you do not want to change your password.</p>
          <div class="form-grid">
            <div class="form-group">
              <label for="current_password">Current Password</label>
              <input type="password" id="current_password" name="current_password" autocomplete="current-password">
            </div>
            <div class="form-group">
              <label for="new_password">New Password</label>
              <input type="password" id="new_password" name="new_password" autocomplete="new-password">
            </div>
            <div class="form-group">
              <label for="new_password_confirmation">Confirm New Password</label>
              <input type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password">
            </div>
          </div>
        </div>

        <div class="form-actions">
          <a href="{{ route('edc.profile.show') }}" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection
