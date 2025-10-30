@extends('edcpanel.layouts.edc')

@section('title','Permissions - EDC')
@section('breadcrumb') Supervisor Profile & Permissions @endsection

@section('content')
  <div class="profile-page">
    <h1 class="page-main-title">Supervisor Profile & Permissions</h1>

    <div class="profile-layout-grid">
      <div class="profile-details-column">
        <div class="card">
          <div class="profile-header">
            <div class="profile-header-left">
              <div class="profile-avatar"><span style="font-size: 2rem; font-weight: 800;">SA</span></div>
              <div class="profile-meta">
                <h2>Supervisor Admin</h2>
                <p class="timestamp">Member since: 15 Aug, 2024</p>
              </div>
            </div>
            <div class="profile-header-right"><div class="status-badge active">Active</div></div>
          </div>
        </div>

        <div class="card">
          <h3 class="card-title">Personal Information</h3>
          <dl class="info-list">
            <div><dt>Full Name</dt><dd>Supervisor Admin</dd></div>
            <div><dt>Email Address</dt><dd>supervisor.admin@example.com</dd></div>
            <div><dt>Mobile Number</dt><dd>+880 1712 345678</dd></div>
            <div><dt>WhatsApp</dt><dd>+880 1712 345678</dd></div>
            <div><dt>Role</dt><dd>Supervisor</dd></div>
          </dl>
        </div>

        <div class="card">
          <h3 class="card-title">Address Information</h3>
          <dl class="info-list">
            <div><dt>Division</dt><dd>Dhaka</dd></div>
            <div><dt>District</dt><dd>Dhaka</dd></div>
            <div><dt>Upazila</dt><dd>Gulshan</dd></div>
            <div><dt>Union / Area</dt><dd>Banani</dd></div>
            <div><dt>Full Address</dt><dd>House 123, Road 45, Block C, Banani, Dhaka-1213</dd></div>
          </dl>
        </div>
      </div>

      <div class="permission-management-column">
        <div class="card">
          <div class="permission-card-header">
            <h3 class="card-title" style="margin:0;padding:0;border:none;">Permission Management</h3>
            <div class="permission-toggles">
              <button class="btn-text" id="selectAllBtn">Select All</button>
              <button class="btn-text" id="deselectAllBtn">Deselect All</button>
            </div>
          </div>

          <div class="permission-groups-container">
            <fieldset class="permission-group">
              <legend class="permission-group-title">Institution Management</legend>
              <div class="permission-grid">
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="inst_view" checked>
                  <span class="custom-checkbox"></span>
                  <span>View Institutions</span>
                </label>
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="inst_add" checked>
                  <span class="custom-checkbox"></span>
                  <span>Add Institutions</span>
                </label>
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="inst_edit">
                  <span class="custom-checkbox"></span>
                  <span>Edit Institutions</span>
                </label>
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="inst_delete">
                  <span class="custom-checkbox"></span>
                  <span>Delete Institutions</span>
                </label>
              </div>
            </fieldset>

            <fieldset class="permission-group">
              <legend class="permission-group-title">Report Access</legend>
              <div class="permission-grid">
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="report_top_sheet" checked>
                  <span class="custom-checkbox"></span>
                  <span>View Top Sheet</span>
                </label>
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="report_edu_invoice" checked>
                  <span class="custom-checkbox"></span>
                  <span>Educational Invoices</span>
                </label>
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="report_non_edu_invoice">
                  <span class="custom-checkbox"></span>
                  <span>Non-Educational Invoices</span>
                </label>
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="report_export">
                  <span class="custom-checkbox"></span>
                  <span>Export Reports</span>
                </label>
              </div>
            </fieldset>

            <fieldset class="permission-group">
              <legend class="permission-group-title">User Management</legend>
              <div class="permission-grid">
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="user_view">
                  <span class="custom-checkbox"></span>
                  <span>View Users</span>
                </label>
                <label class="permission-item">
                  <input type="checkbox" name="permissions[]" value="user_manage_roles" checked>
                  <span class="custom-checkbox"></span>
                  <span>Manage Roles</span>
                </label>
              </div>
            </fieldset>
          </div>

          <div class="form-actions" style="border:none;padding-top:20px;padding-bottom:0;">
            <button type="reset" class="btn btn-reset">Reset</button>
            <button type="submit" class="btn btn-create">Save Changes</button>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
