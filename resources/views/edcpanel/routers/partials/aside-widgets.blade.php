<div class="edclive-card edclive-widget edclive-search-block">
    <div class="edclive-card-head"><b>Search Institution by EDC SL No.</b></div>
    <div class="edclive-card-body">
        <form action="{{ route('edc.routers.showByEdcSlNo') }}" method="GET">
            <div style="display:flex; gap:8px;">
                <input class="edclive-input" style="flex:1" name="edc_sl_no" placeholder="Type EDC SL No" required />
                <button type="submit" class="edclive-btn">Search</button>
            </div>
        </form>
        <div style="display:flex; gap:8px; margin-top:10px;">
            @if($previousRouter)
                <a href="{{ route('edc.routers.show', $previousRouter) }}" class="edclive-btn-outline" style="flex:1; text-align:center; text-decoration:none;">◀ Previous</a>
            @else
                <button class="edclive-btn-outline" style="flex:1; cursor:not-allowed; opacity:0.5;" disabled>◀ Previous</button>
            @endif

            @if($nextRouter)
                <a href="{{ route('edc.routers.show', $nextRouter) }}" class="edclive-btn-outline" style="flex:1; text-align:center; text-decoration:none;">Next ▶</a>
            @else
                <button class="edclive-btn-outline" style="flex:1; cursor:not-allowed; opacity:0.5;" disabled>Next ▶</button>
            @endif
        </div>
    </div>
</div>

<div class="edclive-card edclive-widget">
    <div class="edclive-card-head"><b>Confirmation Trace</b></div>
    <div class="edclive-card-body edclive-kv-grid">
        @foreach($router->confirmations->whereNotIn('type', ['QC Passed', 'QC Failed'])->sortByDesc('created_at') as $confirmation)
            <div class="edclive-kv-item"><span>{{ $confirmation->type }}</span><span class="edclive-muted">: {{ $confirmation->user?->name ?? 'N/A' }}</span></div>
        @endforeach

        @if($latestQcCheck)
            <hr style="grid-column: 1 / -1; border: 0; border-top: 1px solid var(--border); margin: 8px 0;">
            <div class="edclive-kv-item">
                <span>QC Status</span>
                <span class="edclive-muted">: 
                    @if($latestQcCheck->type == 'QC Passed')
                        <b style="color: #16a34a;">Passed</b>
                    @else
                        <b style="color: #ef4444;">Failed</b>
                    @endif
                </span>
            </div>
            <div class="edclive-kv-item"><span>QC Checked By</span><span class="edclive-muted">: {{ $latestQcCheck->user->name }}</span></div>
            <div class="edclive-kv-item"><span>QC Checked At</span><span class="edclive-muted">: {{ $latestQcCheck->created_at->format('d M, Y') }}</span></div>
            <div class="edclive-kv-item">
                <span>Next QC Date</span>
                <span class="edclive-muted">: 
                    @if($latestQcCheck->type == 'QC Passed')
                        {{ $latestQcCheck->created_at->addDays(7)->format('d M, Y') }}
                    @else
                        N/A
                    @endif
                </span>
            </div>
        @else
             <hr style="grid-column: 1 / -1; border: 0; border-top: 1px solid var(--border); margin: 8px 0;">
            <div class="edclive-kv-item"><span>QC Status</span><span class="edclive-muted">: Never Checked</span></div>
        @endif
    </div>
</div>

{{-- === START: CORRECTED CONNECTED DEVICES WIDGET === --}}
<div class="edclive-card edclive-widget">
    <div class="edclive-card-head">
        <b>Connected Devices (<span id="connected-users-count">{{ $router->connectedDevices->count() }}</span>)</b>
    </div>
    <div class="edclive-card-body edclive-users" style="padding: 0;">
        <div class="table-responsive">
            <table id="connected-devices-table" class="admin-table" style="margin:0;">
                <thead>
                    <tr>
                        <th>Hostname</th>
                        <th>MAC Address</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($router->connectedDevices as $device)
                        <tr>
                            <td>{{ $device->hostname ?? 'Unknown Device' }}</td>
                            <td>{{ $device->mac_address }}</td>
                            <td>{{ $device->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Awaiting live data...</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{-- === END: CORRECTED CONNECTED DEVICES WIDGET === --}}


@role('supervisor|super_admin')
<div class="edclive-card edclive-widget">
    <div class="edclive-card-head"><b>Submit QC Status</b></div>
    <div class="edclive-card-body">
        <form action="{{ route('edc.routers.submitQc', $router) }}" method="POST">
            @csrf
            <div style="display:flex; gap:15px; align-items:flex-end;">
                <div style="flex-grow:1;">
                    <label for="qc_status" style="font-weight:600; font-size:.9em; display:block; margin-bottom:5px;">QC Passed *</label>
                    <select name="qc_status" id="qc_status" class="edclive-input" required>
                        <option value="">Select One</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <button type="submit" class="edclive-btn">Update</button>
            </div>
        </form>
    </div>
</div>
@endrole