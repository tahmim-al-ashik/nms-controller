@extends('edcpanel.layouts.edc')

@php
// Helper function to format data for display
if (!function_exists('edcliveFormatBytes')) {
    function edcliveFormatBytes($bytes, $decimals = 2) {
        if ($bytes <= 0) return '0 Bytes';
        $k = 1024; $dm = $decimals < 0 ? 0 : $decimals; $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes, $k));
        return round($bytes / ($k ** $i), $dm) . ' ' . $sizes[$i];
    }
}
@endphp

@section('title', 'Router Session Log: ' . ($router->institution_name ?? $router->mac_address))
@section('breadcrumb')
    <a href="{{ route('edc.routers.show', $router) }}">Router Details</a> > Session Log
@endsection

@section('content')
    {{-- START: NEW ROUTER INFO CARD --}}
    <div class="card">
        <div class="edclive-router-title" style="padding: 1.5rem; text-align:center">
            <div class="edclive-router-icon">📶</div>
            <h2>Router Session Log</h2>
            <div class="edclive-kv-line">
                <span class="edclive-kv"><b>Institution:</b> {{ $router->institution_name ?? 'N/A' }}</span>
                <span class="edclive-kv"><b>ISP:</b> {{ $router->creator?->isp?->name ?? 'N/A' }}</span>
                <span class="edclive-kv"><b>EDC SL:</b> {{ $router->edc_book_sl_no ?? 'N/A' }}</span>
                <span class="edclive-kv"><b>Contact:</b> {{ $router->head_mobile ?? 'N/A' }}</span>
            </div>
        </div>
    </div>
    {{-- END: NEW ROUTER INFO CARD --}}

    {{-- Bandwidth strip + live now --}}
    <div class="card">
        <div class="card-body">
            <h4 class="card-title" style="margin-bottom: 1rem;">Bandwidth Usage</h4>
            @php
                $rx = $router->total_bytes_received;
                $tx = $router->total_bytes_sent;
                $total = ($rx + $tx) > 0 ? ($rx + $tx) : 1;
                $rxPercent = ($rx / $total) * 100;
            @endphp
            <div style="background-color: #e5e7eb; border-radius: 999px; height: 1rem; width: 100%;">
                <div id="rxPercentBar" style="background-color: #3b82f6; height: 1rem; border-radius: 999px; transition: width 0.5s ease; width: {{ $rxPercent }}%;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 0.8rem; color: var(--muted); margin-top: 0.5rem;">
                <div>
                    <span style="font-weight: 600;">RX Total:</span>
                    <span id="RX">{{ edcliveFormatBytes($rx) }}</span>
                    <span id="rxNow" style="margin-left: 0.5rem; padding: 2px 6px; border-radius: 4px; background-color: rgba(59, 130, 246, 0.1); color: #3b82f6;">Now: …</span>
                </div>
                <div>
                    <span style="font-weight: 600;">TX Total:</span>
                    <span id="TX">{{ edcliveFormatBytes($tx) }}</span>
                    <span id="txNow" style="margin-left: 0.5rem; padding: 2px 6px; border-radius: 4px; background-color: rgba(239, 68, 68, 0.1); color: #ef4444;">Now: …</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Live chart --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title" style="margin: 0;">Real-time Bandwidth Graph</h3>
        </div>
        <div class="card-body">
            <canvas id="bandwidthChart" height="100"></canvas>
        </div>
    </div>

    {{-- Online/Offline History Card --}}
    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 class="card-title" style="margin: 0;">Online / Offline History</h3>
            </div>
            <div class="btn-group" role="group">
                <button type="button" data-period="daily" class="btn btn-secondary uptime-period">Daily</button>
                <button type="button" data-period="weekly" class="btn btn-secondary uptime-period">Weekly</button>
                <button type="button" data-period="monthly" class="btn btn-secondary uptime-period">Monthly</button>
            </div>
        </div>
        <div class="card-body">
            <div id="uptimeChart" style="min-height: 350px;"></div>
        </div>
        <div class="card-footer" style="text-align: right; border-top: 1px solid var(--border); padding-top: 15px;">
            <a href="{{ route('edc.routers.show', $router) }}" class="btn btn-secondary">Back to Details</a>
        </div>
    </div>
@endsection

@push('scripts')
{{-- Load Chart.js for the bandwidth chart and ApexCharts for the uptime chart --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

{{-- CORRECTED SCRIPT BLOCK --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // --- 1. SETUP & HELPERS ---
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Helper function to format speed in kbps or Mbps
    function formatSpeed(kbps, precision = 2) {
        if (!+kbps) return '0 kbps';
        kbps = parseFloat(kbps);
        if (kbps < 1000) {
            return `${kbps.toFixed(precision)} kbps`;
        }
        return `${(kbps / 1000).toFixed(precision)} Mbps`;
    }

    // --- 2. LIVE BANDWIDTH CHART (Chart.js) ---
    const bandwidthChartEl = document.getElementById('bandwidthChart');
    if (bandwidthChartEl) {
        const startCalculationUrl = "{{ route('edc.routers.api.start-speed-test', $router) }}";
        const getResultUrl = "{{ route('edc.routers.api.get-speed-result', $router) }}";
        let lastTimestamp = 0;

        const bandwidthChart = new Chart(bandwidthChartEl.getContext('2d'), {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    { label: 'Download (Mbps)', data: [], borderColor: '#3B82F6', backgroundColor: 'rgba(59, 130, 246, 0.2)', fill: true, tension: 0.3 },
                    { label: 'Upload (Mbps)', data: [], borderColor: '#16A34A', backgroundColor: 'rgba(22, 163, 74, 0.2)', fill: true, tension: 0.3 }
                ]
            },
            options: {
                animation: { duration: 400 },
                responsive: true,
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Speed (Mbps)' } },
                    x: { title: { display: true, text: 'Time' } }
                }
            }
        });

        function fetchResult() {
            fetch(getResultUrl)
                .then(res => res.json())
                .then(data => {
                    if (data && data.status === 'success' && data.timestamp > lastTimestamp) {
                        lastTimestamp = data.timestamp;
                        
                        // Convert Bytes/sec to Kilobits/sec (kbps)
                        // Use 1000 for networking, not 1024
                     // Calculate kbps first for the "Now" display
                        const rxKbps = (data.rx_bytes_per_second * 8) / 1000;
                        const txKbps = (data.tx_bytes_per_second * 8) / 1000;

                        // Now calculate Mbps for the chart
                        const rxMbps = rxKbps / 1000;
                        const txMbps = txKbps / 1000;
                        
                        const now = new Date();
                        bandwidthChart.data.labels.push(now.toLocaleTimeString());
                        // Push Mbps values to the chart
                        bandwidthChart.data.datasets[0].data.push(rxMbps.toFixed(2));
                        bandwidthChart.data.datasets[1].data.push(txMbps.toFixed(2));
                        
                        if (bandwidthChart.data.labels.length > 30) {
                            bandwidthChart.data.labels.shift();
                            bandwidthChart.data.datasets.forEach(d => d.data.shift());
                        }
                        
                        bandwidthChart.update();
                        
                        // The "Now" text will still use the smart formatSpeed function
                        document.getElementById('rxNow').textContent = `Now: ${formatSpeed(rxKbps)}`;
                        document.getElementById('txNow').textContent = `Now: ${formatSpeed(txKbps)}`;
                    
                    } else if (data && data.status === 'pending') {
                        // Show "Calculating..." if the job hasn't finished
                        document.getElementById('rxNow').textContent = `Now: Calculating...`;
                        document.getElementById('txNow').textContent = `Now: Calculating...`;
                    }
                }).catch(error => {
                    console.error('Error fetching speed result:', error);
                    document.getElementById('rxNow').textContent = `Now: Error`;
                    document.getElementById('txNow').textContent = `Now: Error`;
                });
        }

        function startCalculation() {
            fetch(startCalculationUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            }).catch(console.error);
        }

        // Start the polling loops
        setInterval(startCalculation, 6000); // Start job every 6s (job takes 4s)
        setInterval(fetchResult, 2000);      // Check for result every 2s
        startCalculation(); // Start the first one immediately
    }

    // --- 3. UPTIME/DOWNTIME HISTORY CHART (ApexCharts) ---
    // (This part of your code was correct and remains unchanged)
    const uptimeChartEl = document.querySelector('#uptimeChart');
    if (uptimeChartEl) {
        const uptimeChartOptions = {
            series: [{ name: 'Status', data: [] }],
            chart: { type: 'area', height: 350, toolbar: { show: false }, animations: { enabled: false } },
            colors: ['#16a34a'],
            dataLabels: { enabled: false },
            stroke: { curve: 'stepline', width: 2 },
            xaxis: { type: 'datetime', labels: { datetimeUTC: false, style: { colors: 'var(--muted)' } } },
            yaxis: {
                min: 0, max: 1, tickAmount: 1,
                labels: {
                    formatter: v => (v === 1 ? 'Online' : (v === 0 ? 'Offline' : '')),
                    style: { colors: 'var(--muted)' }
                }
            },
            tooltip: { x: { format: 'dd MMM yyyy HH:mm:ss' }, y: { formatter: v => (v === 1 ? 'Online' : 'Offline') } },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.6, opacityTo: 0.9, stops: [0, 100] } },
            grid: { borderColor: 'var(--border)' },
            noData: { text: 'Loading…' }
        };

        const uptimeChart = new ApexCharts(uptimeChartEl, uptimeChartOptions);
        uptimeChart.render();

        function normalizeUptimeSeries(data) {
            const points = [[new Date(data.min).getTime(), 1]];
            const maxTs = new Date(data.max).getTime();
            (data.offline_series || []).forEach(iv => {
                const startTs = new Date(iv.start).getTime();
                const endTs = new Date(iv.end).getTime();
                points.push([startTs - 1, 1]);
                points.push([startTs, 0]);
                points.push([endTs - 1, 0]);
                points.push([endTs, 1]);
            });
            points.push([maxTs, points.length > 1 ? points[points.length - 1][1] : 1]);
            return Array.from(new Map(points.sort((a, b) => a[0] - b[0])).entries());
        }

        async function fetchUptime(period = 'daily') {
            document.querySelectorAll('.uptime-period').forEach(btn => {
                btn.classList.toggle('btn-primary', btn.dataset.period === period);
                btn.classList.toggle('btn-secondary', btn.dataset.period !== period);
            });
            const url = `{{ route('edc.routers.api.session-log.data', $router) }}?period=${period}`;
            try {
                const res = await fetch(url, { cache: 'no-store' });
                const json = await res.json();
                uptimeChart.updateSeries([{ data: normalizeUptimeSeries(json) }]);
            } catch (e) {
                console.error(e);
                uptimeChart.updateOptions({ noData: { text: 'Failed to load uptime data.' } });
            }
        }

        document.querySelectorAll('.uptime-period').forEach(btn => {
            btn.addEventListener('click', () => fetchUptime(btn.dataset.period));
        });

        fetchUptime('daily'); // Load initial data
    }
});
</script>
@endpush