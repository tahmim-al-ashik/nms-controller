@extends('edcpanel.layouts.edc')

@section('title', 'Manage Permissions')
@section('breadcrumb') {{ 'Admins > ' . $user->name . ' > Permissions' }} @endsection

@section('content')
    <div class="card">
        <div class="edc-figma-page-title">
            Manage Permissions for {{ $user->name }} ({{ $user->username }})
        </div>

        <form method="POST" action="{{ route('edc.admins.permissions.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="edc-figma-permission-container">
                @foreach($groupedPermissions as $groupName => $permissions)
                    <div class="edc-figma-permission-card">
                        <h3>{{ $groupName }}</h3>
                        <div class="edc-figma-permission-list">
                            @foreach($permissions as $permission)
                                @php
                                    // Cleans up the label, e.g., 'user.create.admin' becomes 'Create Admin'
                                    $label = ucfirst(str_replace('_', ' ', implode(' ', array_slice(explode('.', $permission->name), 1))));
                                @endphp
                                <label class="edc-figma-permission-item">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                        @checked(in_array($permission->name, $userPermissions))>
                                    <span class="edc-figma-custom-checkmark"></span>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="edc-figma-form-actions">
                <button type="reset" class="btn btn-reset">Reset</button>
                <button type="submit" class="btn btn-create">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
