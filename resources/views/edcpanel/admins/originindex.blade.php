@extends('edcpanel.layouts.edc')

@section('title','Admins - EDC')
@section('breadcrumb') Admins @endsection

@section('content')
  <div class="card">
    <div class="filters-grid">
      <div class="filter-group">
        <label class="sr-only" for="statusFilter">Status</label>
        <select id="statusFilter" aria-label="Filter by status">
          <option value="all" selected>All Statuses</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
          <option value="pending">Pending</option>
        </select>
      </div>
      <div class="filter-group"><select aria-label="Filter 2"><option>Select One</option></select></div>
      <div class="filter-group"><select aria-label="Filter 3"><option>Select One</option></select></div>
      <div class="filter-group"><select aria-label="Filter 4"><option>Select One</option></select></div>
      <div class="filter-group"><select aria-label="Filter 5"><option>Select One</option></select></div>
      <div class="filter-group"><select aria-label="Filter 6"><option>Select One</option></select></div>
      <button class="reset-button" type="button" id="resetFilters" aria-label="Reset filters">
        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
          <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/>
        </svg>
        Reset
      </button>
    </div>
    <div class="filter-chips" id="filterChips" aria-live="polite"></div>
  </div>

  <div class="card">
    <div class="table-controls">
      <div class="table-controls-left">
        <select id="status-select-table" aria-label="Filter by Status">
          <option value="">Select One</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>

    <div class="table-controls">
      <div class="table-controls-left">
        <button class="btn btn-secondary">Export</button>
        <select aria-label="Rows per page">
          <option>10</option>
          <option>25</option>
          <option>50</option>
        </select>
        <button class="btn btn-primary">+ Add Admin</button>
      </div>
      <div class="table-controls-right">
        <input type="search" placeholder="Search..." />
        <button class="btn btn-secondary">Clear</button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>SL</th>
            <th>Manager Name</th>
            <th>Username</th>
            <th>Password</th>
            <th>Address</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>Sub Admin</td>
            <td>
              <span class="js-username">subadmin</span>
              <button class="icon-btn js-copy-username" title="Copy Username" aria-label="Copy username subadmin">
                <svg fill="currentColor" viewBox="0 0 16 16">
                  <path d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1z"/>
                </svg>
              </button>
            </td>
            <td>
              <span class="js-password" data-actual="subadmin@123" data-visible="false">●●●●●●</span>
              <button class="icon-btn js-toggle-password" title="View Password" aria-label="Toggle password visibility">
                <svg fill="currentColor" viewBox="0 0 16 16" class="eye-icon">
                  <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                  <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                </svg>
              </button>
            </td>
            <td>1600 Fake Street</td>
            <td><span class="status active">Active</span></td>
            <td>13-08-2025 06:09 PM</td>
            <td class="actions-cell">
              <button class="action-icon action-permissions" title="Permissions">
                <svg viewBox="0 0 16 16"><path d="M3.5 11.5a3.5 3.5 0 1 1 3.163-5H14L15.5 8 14 9.5l-1-1-1 1-1-1-1 1-1-1-1 1H6.663a3.5 3.5 0 0 1-3.163 2zM2.5 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/></svg>
              </button>
              <button class="action-icon action-edit" title="Edit Admin">
                <svg viewBox="0 0 16 16"><path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z"/></svg>
              </button>
              <button class="action-icon action-delete" title="Delete Admin">
                <svg viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5.5a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4H2.5a1 1 0 0 1-1-1V2A1 1 0 0 1 2.5 1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg>
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="table-footer">
      <div class="table-info">Showing 1 to 1 of 1 rows &nbsp; &nbsp; Page 1 of 1</div>
      <nav class="pagination" aria-label="Table navigation">
        <a href="#" class="disabled">&lt; Prev</a>
        <span class="active">1</span>
        <a href="#" class="disabled">Next &gt;</a>
      </nav>
    </div>
  </div>
@endsection
