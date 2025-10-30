@extends('edcpanel.layouts.edc')
@php
    if (!function_exists('edcliveFormatBytes')) {
        function edcliveFormatBytes($bytes, $decimals = 2) {
            if ($bytes <= 0) return '0 Bytes';
            $k = 1024;
            $dm = $decimals < 0 ? 0 : $decimals;
            $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
            $i = (int) floor(log($bytes, $k));
            return sprintf('%s %s', round($bytes / ($k ** $i), $dm), $sizes[$i]);
        }
    }

    if (!function_exists('edcliveFormatSeconds')) {
        function edcliveFormatSeconds($seconds) {
            if ($seconds <= 0) return '0s';
            $s = (int) $seconds;
            $m = intdiv($s, 60); $s %= 60;
            $h = intdiv($m, 60); $m %= 60;
            $d = intdiv($h, 24); $h %= 24;
            $parts = [];
            if ($d > 0) $parts[] = "{$d}d";
            if ($h > 0) $parts[] = "{$h}h";
            if ($m > 0) $parts[] = "{$m}m";
            if ($s > 0 || empty($parts)) $parts[] = "{$s}s";
            return implode(' ', $parts);
        }
    }
@endphp
@section('title', 'Router Info: ' . ($router->institution_name ?? $router->mac_address))
@section('breadcrumb') Routers > Details > {{ $router->institution_name ?? $router->mac_address }} @endsection

@push('styles')
    <style>
     .chart-container-wrapper { position: relative; height: 40vh; min-height: 350px; width: 100%; }
    </style>
@endpush

@section('content')
<div class="router-details-page">
    <div class="edclive-content">
        <section class="edclive-card" id="router-details-section" data-last-inform-timestamp="{{ $lastInformTimestamp }}">
            {{-- Card Head --}}
            <div class="edclive-card-head" style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div class="edclive-router-title">
                    <div class="edclive-router-icon">📶</div>
                    <h2>Router Info</h2>
                    <div class="edclive-kv-line">
                        <span class="edclive-kv"><b>Institution Name:</b> {{ $router->institution_name ?? 'N/A' }}</span>
                        <span class="edclive-kv"><b>Project Creator Name:</b> {{ $router->creator?->name ?? 'N/A' }} ({{ $router->creator?->isp?->name ?? 'N/A' }})</span>
                        <span class="edclive-kv"><b>EDC SL No:</b> {{ $router->edc_book_sl_no ?? 'N/A' }}</span>
                        <span class="edclive-kv"><b>Contact Person Mobile No:</b> {{ $router->head_mobile ?? 'N/A' }}</span>
                    </div>
                </div>
                <div style="text-align: right;">
                    <button class="edclive-btn" id="fetch-data-btn" data-router-id="{{ $router->id }}">Force Refresh</button>
                    <div id="fetch-status-message" style="font-size: 0.8rem; color: var(--muted); margin-top: 5px; min-height: 1rem;">Live data updated at {{ now()->format('h:i:s A') }}</div>
                </div>
            </div>
            
            {{-- Card Body --}}
            <div class="edclive-card-body">
                <div class="edclive-table-title">Router Static Info</div>
                <table id="router-info-table" class="edclive-info-table" data-activation-date="{{ $router->activation_date ? $router->activation_date->toDateString() : '' }}" data-warranty-months="{{ $router->warranty_period_months ?? 0 }}">
                    <tr><td>Model</td><td id="info-model">{{ $router->acs_product_class ?? 'N/A' }} @if($router->router_model)({{ $router->router_model }})@endif</td></tr>
                    <tr><td>Serial Number</td><td id="info-serial">{{ $router->serial_number ?? 'N/A' }}</td></tr>
                    <tr><td>MAC Address</td><td>{{ $router->mac_address ?? 'N/A' }}</td></tr>
                    <tr><td>IP Address</td><td id="info-ip">{{ $router->ipv4_address ?? 'N/A' }}</td></tr>
                    <tr><td>SSID</td><td id="info-ssid">{{ $router->ssid ?? 'N/A' }}</td></tr>
                    <tr><td>Username</td><td id="info-username">{{ $router->tr069_username ?? 'N/A' }}</td></tr>
                    <tr><td>Software Version</td><td id="info-software">{{ $router->software_version ?? 'N/A' }}</td></tr>
                    <tr><td>Hardware Version</td><td id="info-hardware">{{ $router->hardware_version ?? 'N/A' }}</td></tr>
                    <tr><td>Activation Date</td><td>{{ $router->activation_date ? $router->activation_date->format('Y/m/d') : 'Not Set' }}</td></tr>
                    <tr><td>Warranty Period</td><td>{{ $router->warranty_period_months ? $router->warranty_period_months . ' Months' : 'N/A' }}</td></tr>
                    <tr><td>Warranty Remaining</td><td id="warranty-remaining">Calculating...</td></tr>
                </table>

                <div class="edclive-table-title">Data Usages Info</div>
                  <table class="edclive-info-table">
                    <tr><td>Live Download Speed</td><td id="live-download">Calculating...</td></tr>
                    <tr><td>Live Upload Speed</td><td id="live-upload">Calculating...</td></tr>

                    {{-- THIS IS THE CHANGE --}}
                    <tr><td>Total Download </td><td id="total-download">{{ edcliveFormatBytes($router->total_bytes_received) }}</td></tr>
                    <tr><td>Total Upload </td><td id="total-upload">{{ edcliveFormatBytes($router->total_bytes_sent) }}</td></tr>
                    {{-- END OF CHANGE --}}
                    
                    <tr><td>Current Uptime</td><td id="info-uptime">{{ edcliveFormatSeconds($latestTelemetry->uptime_seconds ?? 0) }}</td></tr>
                    <tr>
                        <td>Status</td>
                        <td id="info-status">
                            @if($router->tr069_status == 'online')
                                <span class="edclive-status edclive-online" style="color: #16a34a; font-weight: bold;">● Online</span>
                            @else
                                <span class="edclive-status edclive-offline" style="color: #ef4444; font-weight: bold;">● {{ ucfirst($router->tr069_status) }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr><td>Last Inform</td><td id="info-last-inform">{{ $latestTelemetry ? $latestTelemetry->created_at->diffForHumans() : 'Never' }}</td></tr>
                </table>

               <div class="edclive-card-head" style="justify-content: space-between; align-items: center;">
    <h3 style="margin:0; font-size: 1.1em;">Router Session Log</h3>
    <a href="{{ route('edc.routers.session-log.show', $router) }}" class="edclive-btn-light">View Full Log</a>
</div>
                <div class="edclive-chart-toolbar">
                    <input class="edclive-input" type="date" id="startDateInput" />
                    <span style="color: var(--muted);">to</span>
                    <input class="edclive-input" type="date" id="endDateInput" />
                    <button class="edclive-btn-light" id="sessionLogFilterButton">Filter</button>
                </div>
                <div class="chart-container-wrapper"><canvas id="sessionUsageChart"></canvas></div>
             <div class="edclive-legend" id="chart-legend">
                    <span><i class="edclive-dot" style="background-color: #3B82F6;"></i>Download (Mbps)</span>
                    <span><i class="edclive-dot" style="background-color: #16A34A;"></i>Upload (Mbps)</span>
                    <span style="margin-left: 20px;"><i class="edclive-dot" style="background-color: #EF4444;"></i>Duration (Min)</span>
                    <span style="margin-left: 20px;"><span style="background-color: rgba(239, 68, 68, 0.15); border: 1px solid #EF4444; padding: 0 8px;">&nbsp;</span> Downtime</span>
                </div>
            </div>
        </section>
        <aside>
            @include('edcpanel.routers.partials.aside-widgets')
        </aside>
    </div>
</div>
@endsection
@php
    $liveCountersUrl = \Illuminate\Support\Facades\Route::has('edc.routers.api.live_counters')
        ? route('edc.routers.api.live_counters', $router)
        : route('edc.routers.api.direct_acs_poll', $router); // fallback
@endphp
<script>
  const LIVE_COUNTERS_URL = @json($liveCountersUrl);
</script>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/moment/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment@^1"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@^2"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {


// --- LIVE STREAM STATE (new) ---
let sessionChartDatasets = { dl: null, ul: null, dur: null };
let sessionBaseline = null; // { sent, recv } from first live sample
let lastBytes = null;       // { sent, recv } previous sample
let lastTime  = null;       // previous poll ms
let liveOutageSegments = []; // [{start:number, end:number|null}]
let liveOnline = true;       // assume online until proven otherwise
const ONLINE_THRESHOLD_MS = 5 * 60 * 1000; // 5 min (same as backend)

// keep chart size bounded
const MAX_POINTS = 3000;    // ~4+ hours at 5s, trim older points

function trimDataset(ds) {
    if (!ds || !Array.isArray(ds.data)) return;
    while (ds.data.length > MAX_POINTS) ds.data.shift();
}

    const ROUTER_ID = {{ $router->id }};
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
    const POLLING_INTERVAL = 5000;
    let pollingTimer = null;
    let lastInformTimestamp = document.getElementById('router-details-section').dataset.lastInformTimestamp || '';
    let sessionChart;

    const UIElements = {
        fetchBtn: document.getElementById('fetch-data-btn'),
        statusMsg: document.getElementById('fetch-status-message'),
        model: document.getElementById('info-model'),
        serial: document.getElementById('info-serial'),
        ip: document.getElementById('info-ip'),
        ssid: document.getElementById('info-ssid'),
        username: document.getElementById('info-username'),
        software: document.getElementById('info-software'),
        hardware: document.getElementById('info-hardware'),
        uptime: document.getElementById('info-uptime'),
        lastInform: document.getElementById('info-last-inform'),
        status: document.getElementById('info-status'),
        totalDownload: document.getElementById('total-download'),
        totalUpload: document.getElementById('total-upload'),
        userCount: document.getElementById('connected-users-count'),
        userTableBody: document.querySelector('#connected-devices-table tbody'),
        warrantyRemaining: document.getElementById('warranty-remaining'),
        routerInfoTable: document.getElementById('router-info-table'),
        chartLegend: document.getElementById('chart-legend'),
    };

    const formatBytesJS = (bytes, decimals = 2) => {
        if (!+bytes) return '0 Bytes';
        const k = 1024; const dm = decimals < 0 ? 0 : decimals; const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
    };

    const formatSeconds = (seconds) => {
        if (!seconds || seconds <= 0) return '0s';
        let s = parseInt(seconds, 10);
        const d = Math.floor(s / 86400); s %= 86400; const h = Math.floor(s / 3600); s %= 3600;
        const m = Math.floor(s / 60); s %= 60; const parts = [];
        if (d > 0) parts.push(`${d}d`); if (h > 0) parts.push(`${h}h`);
        if (m > 0) parts.push(`${m}m`); if (s > 0 || parts.length === 0) parts.push(`${s}s`);
        return parts.join(' ');
    };

    const formatSpeed = (kbps, precision = 2) => {
        if (!+kbps) return '0 kbps';
        kbps = parseFloat(kbps);
        if (kbps < 1000) {
            return `${kbps.toFixed(precision)} kbps`;
        }
        return `${(kbps / 1000).toFixed(precision)} Mbps`;
    };

    // --- Single robust param getter (tries IGD + Device roots) ---
    const getParam = (tree, path) => {
        if (!tree || !path) return null;
        if (path.startsWith('_')) {
            return path.split('.').reduce((o, k) => o && o[k], tree);
        }
        const tryPaths = [
            'InternetGatewayDevice.' + path + '._value',
            'Device.' + path + '._value',
        ];
        for (const p of tryPaths) {
            const val = p.split('.').reduce((o, k) => o && o[k], tree);
            if (val !== undefined && val !== null) return val;
        }
        return null;
    };

    function updateUI(acsData) {
        const newTimestamp = acsData._lastInform || '';
        if (newTimestamp === lastInformTimestamp && lastInformTimestamp !== '') return;
        lastInformTimestamp = newTimestamp;

        const ipAddress =
            getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.ExternalIPAddress') ??
            getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.ExternalIPAddress');

        const uptime =
            getParam(acsData, 'DeviceInfo.UpTime') ??
            getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Uptime') ??
            getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Uptime');

        const acsModel = getParam(acsData, '_deviceId._ProductClass') || '';
        const userModel = "{{ $router->router_model ?? '' }}";
        let finalModelText = (acsModel || 'N/A') + (userModel ? ` (${userModel})` : '');

        UIElements.model.textContent = finalModelText.trim();
        UIElements.serial.textContent = getParam(acsData, '_deviceId._SerialNumber') || 'N/A';
        UIElements.software.textContent = getParam(acsData, 'DeviceInfo.SoftwareVersion') || 'N/A';
        UIElements.hardware.textContent = getParam(acsData, 'DeviceInfo.HardwareVersion') || 'N/A';
        UIElements.ssid.textContent = getParam(acsData, 'LANDevice.1.WLANConfiguration.1.SSID') || 'N/A';
        UIElements.username.textContent = getParam(acsData, 'ManagementServer.ConnectionRequestUsername') || 'N/A';
        UIElements.ip.textContent = ipAddress || 'N/A';
        UIElements.uptime.textContent = uptime ? formatSeconds(uptime) : 'N/A';
        UIElements.lastInform.textContent = newTimestamp ? moment(newTimestamp).fromNow() : 'Never';

        const status = (Date.now() - new Date(newTimestamp).getTime()) < 300000 ? 'online' : 'offline';
        UIElements.status.innerHTML = status === 'online'
            ? `<span class="edclive-status edclive-online" style="color: #16a34a; font-weight: bold;">● Online</span>`
            : `<span class="edclive-status edclive-offline" style="color: #ef4444; font-weight: bold;">● Offline</span>`;

        const clientCount = parseInt(getParam(acsData, 'LANDevice.1.Hosts.HostNumberOfEntries') || '0', 10);
        if (UIElements.userCount) UIElements.userCount.textContent = clientCount;

        if (UIElements.userTableBody) {
            UIElements.userTableBody.innerHTML = '';
            if (clientCount > 0) {
                for (let i = 1; i <= clientCount; i++) {
                    const mac = getParam(acsData, `LANDevice.1.Hosts.Host.${i}.MACAddress`);
                    if (mac) {
                        const row = `<tr>
                            <td>${getParam(acsData, `LANDevice.1.Hosts.Host.${i}.HostName`) || 'Unknown Device'}</td>
                            <td>${mac}</td>
                            <td>${getParam(acsData, `LANDevice.1.Hosts.Host.${i}.IPAddress`) || 'N/A'}</td>
                        </tr>`;
                        UIElements.userTableBody.insertAdjacentHTML('beforeend', row);
                    }
                }
            } else {
                UIElements.userTableBody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">No connected devices found.</td></tr>';
            }
        }
    }

    async function pollForLiveData() {
        try {
            const response = await fetch(`{{ route('edc.routers.api.direct_acs_poll', ['router' => $router->id]) }}`);
            if (!response.ok) throw new Error(`Server responded with ${response.status}`);
            const result = await response.json();
            if (result.status === 'success') {
                UIElements.statusMsg.textContent = `Live data updated at ${moment().format('h:mm:ss A')}`;
                UIElements.statusMsg.style.color = 'var(--muted)';
                updateUI(result.data);
            } else {
                throw new Error(result.message || 'Unknown error from API');
            }
        } catch (error) {
            console.error('Polling failed:', error);
            UIElements.statusMsg.textContent = 'Connection error. Retrying...';
            UIElements.statusMsg.style.color = '#ef4444';
        }
    }
    
    UIElements.fetchBtn.addEventListener('click', async () => {
        UIElements.fetchBtn.disabled = true;
        UIElements.statusMsg.textContent = 'Sending refresh command...';
        try {
            const response = await fetch(`{{ route('edc.routers.api.refresh_acs_object', $router) }}`, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
            });
            const result = await response.json();
            UIElements.statusMsg.textContent = result.message;
            setTimeout(pollForLiveData, 1500);
        } catch (error) {
            UIElements.statusMsg.textContent = 'Failed to send command.';
        } finally {
            setTimeout(() => { UIElements.fetchBtn.disabled = false; }, 3000);
        }
    });

    
(function () {
    const canvas = document.getElementById('sessionUsageChart');
    if (!canvas) return;

    const startDateInput = document.getElementById('startDateInput');
    const endDateInput   = document.getElementById('endDateInput');
    const filterButton   = document.getElementById('sessionLogFilterButton');


    const downtimePlugin = {
  id: 'downtimePlugin',
  beforeDraw(chart, args, options) {
    const { ctx, chartArea: { top, bottom }, scales: { x } } = chart;
    const outages = options.outages || [];
    const liveOutages = options.liveOutages || [];

    const paint = (startTs, endTs) => {
      const xStart = x.getPixelForValue(startTs);
      const xEnd   = x.getPixelForValue(endTs ?? Date.now());
      const drawStart = Math.max(xStart, x.left);
      const drawEnd   = Math.min(xEnd, x.right);
      if (drawEnd > drawStart) ctx.fillRect(drawStart, top, drawEnd - drawStart, bottom - top);
    };

    ctx.save();
    ctx.fillStyle = 'rgba(239, 68, 68, 0.15)';
    outages.forEach(o => paint(moment(o.outage_started_at).valueOf(), o.outage_ended_at ? moment(o.outage_ended_at).valueOf() : Date.now()));
    liveOutages.forEach(seg => paint(seg.start, seg.end));
    ctx.restore();
  }
};

   function buildOrRebuildChart(startDate, endDate) {
        const url = `{{ route('edc.routers.api.telemetryData', ['router' => $router->id]) }}?start_date=${startDate}&end_date=${endDate}`;

        fetch(url)
            .then(r => r.json())
            .then(data => {
                const sessions = Array.isArray(data.sessions) ? data.sessions : [];
                const outages  = Array.isArray(data.outages)  ? data.outages  : [];

                // UIElements.totalDownload.textContent = formatBytesJS((data.totals?.download) || 0); // <-- DELETE THIS LINE
                // UIElements.totalUpload.textContent   = formatBytesJS((data.totals?.upload)   || 0); // <-- DELETE THIS LINE

                UIElements.chartLegend.style.display = sessions.length === 0 ? 'none' : 'flex';

                canvas.style.display = 'block';

                const downloadRateData = sessions.map(item => ({ x: moment(item.timestamp).valueOf(), y: (Number(item.download_rate_kbps) * 8 / 1000) || 0 }));
                const uploadRateData   = sessions.map(item => ({ x: moment(item.timestamp).valueOf(), y: (Number(item.upload_rate_kbps) * 8 / 1000)   || 0 }));
                const sessionTimeData  = sessions.map(item => ({ x: moment(item.timestamp).valueOf(), y: Number(item.session_time_minutes) || 0 }));

                const config = {
                    type: 'line',
                    data: {
                        datasets: [
                            {
                                label: 'Download (Mbps)',
                                data: downloadRateData,
                                borderColor: '#3B82F6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                fill: true, tension: 0.3, pointRadius: 0,
                                borderWidth: 2, yAxisID: 'yRate', spanGaps: true
                            },
                            {
                               label: 'Upload (Mbps)',
                                data: uploadRateData,
                                borderColor: '#8B5CF6',
                                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                                fill: true, tension: 0.3, pointRadius: 0,
                                borderWidth: 2, yAxisID: 'yRate', spanGaps: true
                            },
                            {
                                label: 'Duration (Min)',
                                data: sessionTimeData,
                                borderColor: '#F59E0B',
                                borderDash: [5, 5],
                                fill: false, tension: 0.3, pointRadius: 0,
                                borderWidth: 1.5, yAxisID: 'yDuration', spanGaps: true
                            }
                        ]
                    },
                    plugins: [downtimePlugin],
                    options: {
                        responsive: true, maintainAspectRatio: false, normalized: true, animation: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            downtimePlugin: { outages: outages, liveOutages: liveOutageSegments },
                            legend: { display: false },
                            tooltip: {
                                bodySpacing: 6, titleSpacing: 6,
                                callbacks: {
                                    title: (items) => items?.length ? moment(items[0].parsed.x).format('MMM D, h:mm:ss A') : ''
                                }
                            },
                            zoom: {
                                pan: { enabled: true, mode: 'x', modifierKey: 'shift' },
                                zoom: { wheel: { enabled: true }, pinch: { enabled: true }, mode: 'x' }
                            }
                        },
                        scales: {
                            x: {
                                type: 'time',
                                time: { unit: 'hour', tooltipFormat: 'll HH:mm', displayFormats: { hour: 'hA' } },
                                grid: { display: false },
                                ticks: { color: 'var(--muted)', maxRotation: 0 }
                            },
                            yRate: {
                                type: 'linear', position: 'left', beginAtZero: true,
                                title: { display: true, text: 'Bandwidth (KB/s)', color: 'var(--muted)' },
                                grid: { color: 'var(--border)' }, ticks: { color: 'var(--muted)' }
                            },
                            yDuration: {
                                type: 'linear', position: 'right', beginAtZero: true,
                                title: { display: true, text: 'Uptime Duration (Min)', color: 'var(--muted)' },
                                grid: { drawOnChartArea: false }, ticks: { color: 'var(--muted)' }
                            }
                        }
                    }
                };

                if (sessionChart) sessionChart.destroy();
                sessionChart = new Chart(canvas.getContext('2d'), config);

                // keep fast references to datasets for streaming updates
                sessionChartDatasets.dl  = sessionChart.data.datasets[0];
                sessionChartDatasets.ul  = sessionChart.data.datasets[1];
                sessionChartDatasets.dur = sessionChart.data.datasets[2];

                // reset live session baseline/totals when the user changes filter
                sessionBaseline = null;
                lastBytes = null;
                lastTime = null;
                liveOutageSegments = [];
                liveOnline = true;
                // force plugin to re-read our live segments
                sessionChart.options.plugins.downtimePlugin.liveOutages = liveOutageSegments;
                sessionChart.update('none');
            })
            .catch(err => console.error('Error fetching chart data:', err));
    }

    const today = new Date();
    const thirtyDaysAgo = new Date(today);
    thirtyDaysAgo.setDate(today.getDate() - 29);
    endDateInput.value = today.toISOString().split('T')[0];
    startDateInput.value = thirtyDaysAgo.toISOString().split('T')[0];

    // initial load
    buildOrRebuildChart(startDateInput.value, endDateInput.value);
    // rebuild on filter click
    filterButton.addEventListener('click', () => buildOrRebuildChart(startDateInput.value, endDateInput.value));

    // NOTE: removed the 60s auto-refresh that used to destroy and rebuild the chart.
})();


    // Warranty calc
    (function setupWarranty() {
        if (!UIElements.routerInfoTable || !UIElements.warrantyRemaining) return;
        const activationDateString = UIElements.routerInfoTable.dataset.activationDate;
        const periodMonths = parseInt(UIElements.routerInfoTable.dataset.warrantyMonths || "0", 10);
        if (!activationDateString || !periodMonths) {
            UIElements.warrantyRemaining.textContent = 'N/A'; return;
        }
        const expiryDate = new Date(activationDateString);
        expiryDate.setMonth(expiryDate.getMonth() + periodMonths);
        const diffDays = Math.ceil((expiryDate - new Date()) / (1000 * 60 * 60 * 24));
        if (diffDays > 0) {
            UIElements.warrantyRemaining.textContent = `${diffDays} days remaining`;
            UIElements.warrantyRemaining.style.color = diffDays < 30 ? '#ef4444' : '#16a34a';
            UIElements.warrantyRemaining.style.fontWeight = 'bold';
        } else {
            UIElements.warrantyRemaining.textContent = 'Expired';
            UIElements.warrantyRemaining.style.color = '#6b7280';
            UIElements.warrantyRemaining.style.fontWeight = 'bold';
        }
    })();

    // Start live polling (status + UI fields)
    pollForLiveData();
    pollingTimer = setInterval(pollForLiveData, POLLING_INTERVAL);

async function pollLiveSpeed() {
  try {
    let payload = null;

    // 1) Try lean endpoint if present
    if (LIVE_COUNTERS_URL && LIVE_COUNTERS_URL.includes('live-counters')) {
      try {
        const lean = await fetch(LIVE_COUNTERS_URL, { cache: 'no-store' });
        if (lean.ok) {
          const p = await lean.json();
          if (p && p.status === 'success' && p.bytes) {
            payload = p; // expected: {status:'success', ts, bytes:{sent,recv}, uptime, online, lastInfo}
          } else {
            console.debug('[live-counters] ok but missing bytes -> will fallback', p);
          }
        } else {
          console.debug('[live-counters] HTTP', lean.status, '-> will fallback');
        }
      } catch (e) {
        console.debug('[live-counters] error -> will fallback', e);
      }
    } else {
      console.debug('LIVE_COUNTERS_URL not set or not a lean endpoint -> using fallback');
    }

    // 2) Fallback to full ACS tree
    if (!payload) {
      const res = await fetch(`{{ route('edc.routers.api.direct_acs_poll', $router) }}`, { cache: 'no-store' });
      if (!res.ok) throw new Error(`direct_acs_poll HTTP ${res.status}`);
      const result = await res.json();
      if (result.status !== 'success') throw new Error(result.message || 'direct_acs_poll failed');

      const acsData = result.data;
      const getParam = (tree, path) => {
        if (!tree || !path) return null;
        if (path.startsWith('_')) return path.split('.').reduce((o, k) => o && o[k], tree);
        const tryPaths = [
          'InternetGatewayDevice.' + path + '._value',
          'Device.' + path + '._value',
        ];
        for (const p of tryPaths) {
          const val = p.split('.').reduce((o, k) => o && o[k], tree);
          if (val !== undefined && val !== null) return val;
        }
        return null;
      };

     const sent =
  getParam(acsData, 'WANDevice.1.WANCommonInterfaceConfig.TotalBytesSent') ??
  getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.TotalBytesSent') ??
  getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Stats.TotalBytesSent') ??
  // TR-181
  getParam(acsData, 'IP.Interface.1.Stats.BytesSent') ??
  getParam(acsData, 'IP.Interface.2.Stats.BytesSent') ?? 0;

const recv =
  getParam(acsData, 'WANDevice.1.WANCommonInterfaceConfig.TotalBytesReceived') ??
  getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.TotalBytesReceived') ??
  getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Stats.TotalBytesReceived') ??
  // TR-181
  getParam(acsData, 'IP.Interface.1.Stats.BytesReceived') ??
  getParam(acsData, 'IP.Interface.2.Stats.BytesReceived') ?? 0;


      const uptime =
        getParam(acsData, 'DeviceInfo.UpTime') ??
        getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Uptime') ??
        getParam(acsData, 'WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Uptime') ?? 0;

      const lastInform = acsData._lastInform || null;
      const online = lastInform ? (Date.now() - new Date(lastInform).getTime()) < ONLINE_THRESHOLD_MS : false;

      payload = { status: 'success', ts: Date.now(), bytes: { sent: +sent, recv: +recv }, uptime: +uptime, online, lastInfo: lastInform };
    }

    // 3) Use payload
    const now = payload.ts || Date.now();
    const cur = { sent: payload.bytes.sent, recv: payload.bytes.recv };
    const uptimeSec = payload.uptime || 0;

    if (!sessionBaseline) sessionBaseline = { ...cur };

    if (typeof payload.online === 'boolean') {
      if (payload.online !== liveOnline) {
        liveOnline = payload.online;
        if (!liveOnline) {
          liveOutageSegments.push({ start: now, end: null });
        } else {
          const lastSeg = liveOutageSegments[liveOutageSegments.length - 1];
          if (lastSeg && lastSeg.end === null) lastSeg.end = now;
        }
        if (sessionChart) sessionChart.update('none');
      }
    }

    // const totalDownThisSession = cur.recv >= sessionBaseline.recv ? (cur.recv - sessionBaseline.recv) : cur.recv;
    // const totalUpThisSession   = cur.sent >= sessionBaseline.sent ? (cur.sent - sessionBaseline.sent) : cur.sent;

    // UIElements.totalDownload.textContent = formatBytesJS(totalDownThisSession);
    // UIElements.totalUpload.textContent   = formatBytesJS(totalUpThisSession);

 if (lastBytes && lastTime) {
      const seconds = (now - lastTime) / 1000;
      if (seconds > 0) {
        let downDiff = cur.recv - lastBytes.recv;
        let upDiff   = cur.sent - lastBytes.sent;
        if (downDiff < 0) downDiff = cur.recv;
        if (upDiff   < 0) upDiff   = cur.sent;

      const downRateKBs = downDiff / seconds / 1024; // This is Kilobytes/sec
        const upRateKBs   = upDiff   / seconds / 1024; // This is Kilobytes/sec

const downRateKbps = downRateKBs * 8; // (approx, but fine for text)
        const upRateKbps   = upRateKBs * 8;

const downRateMbps = downRateKbps / 1000;
        const upRateMbps   = upRateKbps / 1000;

     document.getElementById('live-download').textContent = formatSpeed(downRateKbps);
        document.getElementById('live-upload').textContent   = formatSpeed(upRateKbps);

       if (sessionChart && sessionChartDatasets.dl && sessionChartDatasets.ul && sessionChartDatasets.dur) {
          // Push Mbps values to the chart
          sessionChartDatasets.dl.data.push({ x: now, y: downRateMbps });
          sessionChartDatasets.ul.data.push({ x: now, y: upRateMbps });
          sessionChartDatasets.dur.data.push({ x: now, y: uptimeSec / 60 });
          trimDataset(sessionChartDatasets.dl);
          trimDataset(sessionChartDatasets.ul);
          trimDataset(sessionChartDatasets.dur);
          sessionChart.options.plugins.downtimePlugin.liveOutages = liveOutageSegments;
          sessionChart.update('none');
        }
      }
    } else {
      document.getElementById('live-download').textContent = '0 kbps';
      document.getElementById('live-upload').textContent   = '0 kbps';
    }
    lastBytes = cur;
    lastTime  = now;

    if (uptimeSec) UIElements.uptime.textContent = formatSeconds(uptimeSec);
  } catch (e) {
    console.error('Live speed poll failed', e);
    document.getElementById('live-download').textContent = 'Error';
    document.getElementById('live-upload').textContent   = 'Error';
  }
}
    setInterval(pollLiveSpeed, 5000);
    pollLiveSpeed();
});
</script>
@endpush
