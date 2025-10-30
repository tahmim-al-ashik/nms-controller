@extends('edcpanel.layouts.edc')

@section('title', 'Live Graph: ' . ($router->institution_name ?? $router->mac_address))
@section('breadcrumb') Routers > {{ $router->institution_name ?? $router->mac_address }} > Live Graph @endsection

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 class="card-title" style="margin: 0;">Live Bandwidth Usage</h3>
            <p style="margin: 5px 0 0; color: var(--muted); font-size: 0.9em;">
                {{ $router->institution_name ?? $router->mac_address }}
            </p>
        </div>
        <div id="live-status-indicator" style="font-weight: bold;">
            Connecting...
        </div>
    </div>
    <div class="card-body">
        <div id="liveBandwidthChart" style="min-height: 400px;"></div>
    </div>
    <div class="card-footer" style="text-align: right; border-top: 1px solid var(--border); padding-top: 15px;">
        <a href="{{ route('edc.routers.show', $router) }}" class="btn btn-secondary">Back to Details</a>
    </div>
</div>
@endsection

@push('scripts')
{{-- ApexCharts is already in your layout --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const routerId = {{ $router->id }};
    const statusIndicator = document.getElementById('live-status-indicator');
    
    // Store previous data points for rate calculation
    let lastData = { time: null, sent: 0, received: 0 };

    const options = {
        chart: {
            height: 400,
            type: 'area',
            animations: {
                enabled: true,
                easing: 'linear',
                dynamicAnimation: { speed: 1000 }
            },
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        series: [
            { name: 'Download', data: [] },
            { name: 'Upload', data: [] }
        ],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        xaxis: {
            type: 'datetime',
            range: 60000, // Show 1 minute of data
            labels: { datetimeUTC: false, style: { colors: 'var(--muted)'} }
        },
        yaxis: {
            title: { text: 'Speed (kbps)', style: { color: 'var(--muted)' } },
            labels: {
                formatter: val => val.toFixed(0),
                style: { colors: 'var(--muted)' }
            }
        },
        tooltip: {
            x: { format: 'h:mm:ss TT' },
            y: { formatter: val => `${val.toFixed(2)} kbps` }
        },
        legend: { position: 'top' },
        colors: ['#3B82F6', '#16A34A'],
        grid: { borderColor: 'var(--border)' }
    };

    const chart = new ApexCharts(document.querySelector("#liveBandwidthChart"), options);
    chart.render();

    function fetchAndUpdateChart() {
        fetch(`{{ route('edc.routers.live-bandwidth', $router) }}`)
            .then(res => {
                if (!res.ok) throw new Error(`Server responded with ${res.status}`);
                return res.json();
            })
            .then(data => {
                const currentTime = data.timestamp;

                if (lastData.time) { // We can only calculate speed after the first data point
                    const timeDiffSeconds = (currentTime - lastData.time) / 1000;
                    
                    // Avoid division by zero if interval is too fast
                    if (timeDiffSeconds > 0) { 
                        const downloadBytesDiff = data.bytes_received - lastData.received;
                        const uploadBytesDiff = data.bytes_sent - lastData.sent;
                        
                        // Calculate speed in kilobits per second (kbps)
                        const downloadSpeedKbps = (downloadBytesDiff * 8) / timeDiffSeconds / 1024;
                        const uploadSpeedKbps = (uploadBytesDiff * 8) / timeDiffSeconds / 1024;

                        chart.appendData([{
                            data: [
                                { x: currentTime, y: downloadSpeedKbps >= 0 ? downloadSpeedKbps : 0 },
                                { x: currentTime, y: uploadSpeedKbps >= 0 ? uploadSpeedKbps : 0 }
                            ]
                        }]);

                        statusIndicator.textContent = '● Live';
                        statusIndicator.style.color = '#16a34a';
                    }
                }
                
                // Update lastData for the next calculation
                lastData = {
                    time: currentTime,
                    sent: data.bytes_sent,
                    received: data.bytes_received
                };
            })
            .catch(err => {
                console.error("Error fetching live data:", err);
                statusIndicator.textContent = '● Error';
                statusIndicator.style.color = '#ef4444';
            });
    }

    // Start polling every 3 seconds
    setInterval(fetchAndUpdateChart, 3000);
});
</script>
@endpush