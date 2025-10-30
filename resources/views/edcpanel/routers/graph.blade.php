@extends('edcpanel.layouts.edc')
@section('title', 'Live Graphs')
@section('breadcrumb', 'Graphs: ' . $router->mac_address)

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="card-title mb-0">Live Graphs for {{ $router->mac_address }}</h4>

    <!-- ✅ Add data-router-id -->
    <button
      type="button"
      id="fetch-data-btn"
      class="btn btn-primary btn-sm"
      data-router-id="{{ $router->id }}"
    >Fetch Live Data</button>
  </div>

  <div class="card-body">
    <div id="status-message" class="alert alert-info" style="display:none;"></div>

    <div class="row">
      <div class="col-lg-8">
        <h5>Live Bandwidth Usage</h5>
        <canvas id="bandwidthChart"></canvas>
      </div>
      <div class="col-lg-4">
        <h5>Online/Offline Status</h5>
        <canvas id="statusChart"></canvas>
      </div>
    </div>

    <div class="mt-4">
      <a href="{{ route('edc.routers.show', $router) }}" class="btn btn-secondary">Back to Details</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  {{-- Keep Chart.js if your charts are rendered client-side --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  {{-- If you also had chart-setup code, keep ONLY the chart init here.
       Do NOT re-bind the Fetch button here; edc.js already binds it. --}}
@endpush
