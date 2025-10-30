<?php

namespace App\Http\Controllers;

use App\Jobs\CalculateRouterSpeedJob;
use App\Models\Router;
use App\Models\RouterOutage;
use App\Models\User;
use App\Models\Ministry;
use App\Models\RouterTelemetry; // <-- Add this use statement
use Illuminate\Http\Request;
use App\Jobs\FetchRouterDataJob;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\GenieAcsService;
use Illuminate\Support\Arr;

class RouterController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'activated']);
        // Note: I'm assuming 'permission:router.view.any|router.view.assigned' covers all show/view methods
        $this->middleware('permission:router.view.any|router.view.assigned')->only(['index', 'show', 'graph', 'fetchLiveData', 'getLiveData', 'showByMac', 'showByMacQuery', 'showByEdcSlNo', 'getTelemetryData']);
        $this->middleware('permission:router.create')->only(['create', 'store']);
    }

   // In app/Http/Controllers/RouterController.php

// public function index(Request $request)
// {
//     $request->validate([
//         'ministry' => ['nullable', 'integer', 'exists:ministries,id'],
//         'manager'  => ['nullable', 'integer', 'exists:users,id'],
//         'status'   => ['nullable', 'string', 'in:online,offline'],
//         'q'        => ['nullable', 'string', 'max:100'],
//         'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
//         'division' => ['nullable', 'string'],
//         'district' => ['nullable', 'string'],
//         'upazila'  => ['nullable', 'string'],
//         'union'    => ['nullable', 'string'],
//     ]);

//     $user = auth()->user();
//     $query = Router::query();

//     if (!$user->hasRole('super_admin')) {
//         $ministryIds = $user->ministries()->pluck('ministries.id');
//         $query->whereIn('ministry_id', $ministryIds);
//     }

//     if ($request->filled('ministry')) { $query->where('ministry_id', $request->input('ministry')); }
//     if ($request->filled('manager')) { $query->where('manager_id', $request->input('manager')); }
//     if ($request->filled('status')) { $query->where('tr069_status', $request->input('status')); }
//     if ($request->filled('division')) { $query->where('division', $request->input('division')); }
//     if ($request->filled('district')) { $query->where('district', $request->input('district')); }
//     if ($request->filled('upazila')) { $query->where('upazila', $request->input('upazila')); }
//     if ($request->filled('union')) { $query->where('union', $request->input('union')); }
//     if ($request->filled('q')) {
//         $searchTerm = $request->input('q');
//         $query->where(fn($q) => $q->where('institution_name', 'like', "%{$searchTerm}%")->orWhere('mac_address', 'like', "%{$searchTerm}%"));
//     }

//     $perPage = $request->input('per_page', 10);

//     // --- START: CORRECTED CODE ---
//     // 1. Assign the result of the query to the $routers variable.
//     // 2. Eager load the relationships for efficiency.
//     $routers = $query->with(['ministry', 'firstTelemetryToday', 'latestTelemetryToday'])
//                      ->latest('created_at')
//                      ->paginate($perPage)
//                      ->withQueryString();

//     // 3. The old foreach loop is no longer needed and has been removed.
//     // --- END: CORRECTED CODE ---

//     $ministries = Ministry::orderBy('name')->get();
//     $managers   = User::role(['project_manager', 'ministry_manager'])->orderBy('name')->get();
//     $divisions  = DB::table('divisions')->orderBy('name')->get();
//     $districts  = DB::table('districts')->orderBy('name')->get();
//     $upazilas   = DB::table('upazilas')->orderBy('name')->get();
//     $unions     = DB::table('unions')->orderBy('name')->get();

//     return view('edcpanel.routers.index', compact(
//         'routers',
//         'ministries',
//         'managers',
//         'divisions',
//         'districts',
//         'upazilas',
//         'unions'
//     ));
// }


public function index(Request $request)
{
    $request->validate([
        'ministry' => ['nullable', 'integer', 'exists:ministries,id'],
        'manager'  => ['nullable', 'integer', 'exists:users,id'],
        'status'   => ['nullable', 'string', 'in:online,offline'],
        'q'        => ['nullable', 'string', 'max:100'],
        'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
        'division' => ['nullable', 'string'],
        'district' => ['nullable', 'string'],
        'upazila'  => ['nullable', 'string'],
        'union'    => ['nullable', 'string'],
    ]);

    // --- 2. Build the Base Query ---
    $user = auth()->user();
    $query = Router::query();

    // --- 3. Apply Scoping and Filters ---

    // ======================== [ START: NEW CODE ] ========================
    // Scope for Project Admins by ISP
    if ($user->hasRole('project_admin') && $user->isp_id) {
        $userIspId = $user->isp_id;
        $query->whereHas('creator', function ($q) use ($userIspId) {
            $q->where('isp_id', $userIspId);
        });
    }

    elseif ($user->hasRole('project_supervisor')) {
        $projectAdmin = $user->creator;
        if ($projectAdmin && $projectAdmin->isp_id) {
            $ispId = $projectAdmin->isp_id;
            $query->whereHas('creator', fn($q) => $q->where('isp_id', $ispId));
        } else {
            $query->whereRaw('1 = 0');
        }
    }
    // ========================= [ END: NEW CODE ] =========================
    // Scope for other non-super-admins
    elseif (!$user->hasAnyRole(['super_admin', 'admin', 'supervisor'])) {
        $ministryIds = $user->ministries()->pluck('ministries.id');
        $query->whereIn('ministry_id', $ministryIds);
    }

    elseif ($user->hasRole('project_manager')) {
        $projectAdmin = $user->creator; // Get the manager's creator (the project_admin)
        if ($projectAdmin && $projectAdmin->isp_id) {
            $ispId = $projectAdmin->isp_id;
            $query->whereHas('creator', fn($q) => $q->where('isp_id', $ispId));
        } else {
            // If manager isn't properly linked to an ISP, show nothing
            $query->whereRaw('1 = 0');
        }
    }

    // Apply filters
    if ($request->filled('ministry')) { $query->where('ministry_id', $request->input('ministry')); }
    if ($request->filled('manager')) { $query->where('manager_id', $request->input('manager')); }
    if ($request->filled('status')) { $query->where('tr069_status', $request->input('status')); }
    if ($request->filled('division')) { $query->where('division', $request->input('division')); }
    if ($request->filled('district')) { $query->where('district', $request->input('district')); }
    if ($request->filled('upazila')) { $query->where('upazila', $request->input('upazila')); }
    if ($request->filled('union')) { $query->where('union', $request->input('union')); }
    if ($request->filled('q')) {
        $searchTerm = $request->input('q');
        $query->where(fn($q) => $q->where('institution_name', 'like', "%{$searchTerm}%")->orWhere('mac_address', 'like', "%{$searchTerm}%"));
    }

    $perPage = $request->input('per_page', 10);

    // Eager load relationships for efficiency
    $routers = $query->with(['ministry', 'firstTelemetryToday', 'latestTelemetryToday'])
                     ->latest('created_at')
                     ->paginate($perPage)
                     ->withQueryString();

    // --- START: NEW CALCULATION LOGIC ---
    // Calculate daily usage for each router after fetching them
    foreach ($routers as $router) {
        $firstRecord = $router->firstTelemetryToday;
        $lastRecord = $router->latestTelemetryToday;

        $dailyUpload = 0;
        $dailyDownload = 0;

        if ($firstRecord && $lastRecord) {
            $dailyUpload = $lastRecord->bytes_sent - $firstRecord->bytes_sent;
            $dailyDownload = $lastRecord->bytes_received - $firstRecord->bytes_received;
        } elseif ($lastRecord) { // Case for only one record today
            $dailyUpload = $lastRecord->bytes_sent;
            $dailyDownload = $lastRecord->bytes_received;
        }

        // Attach the calculated values to the router object
        $router->dailyUpload = $dailyUpload > 0 ? $dailyUpload : 0;
        $router->dailyDownload = $dailyDownload > 0 ? $dailyDownload : 0;
    }
    // --- END: NEW CALCULATION LOGIC ---

    $ministries = Ministry::orderBy('name')->get();
    $managers   = User::role(['project_manager', 'ministry_manager'])->orderBy('name')->get();
    $divisions  = DB::table('divisions')->orderBy('name')->get();
    $districts  = DB::table('districts')->orderBy('name')->get();
    $upazilas   = DB::table('upazilas')->orderBy('name')->get();
    $unions     = DB::table('unions')->orderBy('name')->get();

    return view('edcpanel.routers.index', compact(
        'routers', 'ministries', 'managers', 'divisions',
        'districts', 'upazilas', 'unions'
    ));
}



// public function getLiveCounters(Router $router, GenieAcsService $acs)
// {
//     try {
//         $device = $acs->findActiveDeviceForRouter($router);
//         if (!$device) {
//             return response()->json(['status' => 'error', 'message' => 'Device not found'], 404);
//         }

//         $get = fn($p) => GenieAcsService::getParam($device, $p);

//         $sent = $get('WANDevice.1.WANCommonInterfaceConfig.TotalBytesSent')
//             ?? $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.TotalBytesSent')
//             ?? $get('WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Stats.TotalBytesSent') ?? 0;

//         $recv = $get('WANDevice.1.WANCommonInterfaceConfig.TotalBytesReceived')
//             ?? $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Stats.TotalBytesReceived')
//             ?? $get('WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Stats.TotalBytesReceived') ?? 0;

//         $uptime = $get('DeviceInfo.UpTime')
//             ?? $get('WANDevice.1.WANConnectionDevice.1.WANPPPConnection.1.Uptime')
//             ?? $get('WANDevice.1.WANConnectionDevice.1.WANIPConnection.1.Uptime') ?? 0;

//         $lastInform = $device['_lastInform'] ?? null;
//         $online = $lastInform ? (time() - strtotime($lastInform)) < 300 : false;

//         return response()->json([
//             'status'   => 'success',
//             'ts'       => now()->valueOf(),
//             'bytes'    => ['sent' => (int)$sent, 'recv' => (int)$recv],
//             'uptime'   => (int)$uptime,
//             'online'   => $online,
//             'lastInfo' => $lastInform,
//         ]);
//     } catch (\Throwable $e) {
//         return response()->json(['status' => 'error', 'message' => 'Server Error'], 500);
//     }
// }



    public function getLiveCounters(Router $router, GenieAcsService $acs)
{
    try {
        $device = $acs->findActiveDeviceForRouter($router);
        if (!$device) return response()->json(['status' => 'error', 'message' => 'Device not found'], 404);

        $c = GenieAcsService::extractCounters($device);

       $c = GenieAcsService::extractCounters($device);
$lastInform = $c['_lastInform'] ?? null;
$online = $lastInform ? (time() - strtotime($lastInform)) < 300 : false;

return response()->json([
  'status' => 'success',
  'ts'     => now()->valueOf(),
  'bytes'  => ['sent' => $c['bytes_sent'], 'recv' => $c['bytes_received']],
  'uptime' => $c['uptime'],
  'online' => $online,
  'lastInfo' => $lastInform,
]);
    } catch (\Throwable $e) {
        \Log::error("getLiveCounters failed: ".$e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Server Error'], 500);
    }
}


    public function create(Request $request)
    {
        $ministry = Ministry::findOrFail($request->query('ministry'));
        $managers = User::role('project_manager')
            ->where('created_by_user_id', auth()->id())
            ->orderBy('name')->get();

        return view('edcpanel.routers.create', compact('ministry', 'managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ministry_id' => ['required', 'integer', 'exists:ministries,id'],
            'manager_id'  => ['required', 'integer', 'exists:users,id'],
            'mac_address' => ['required', 'string', 'unique:routers,mac_address'],
        ]);
        $fullData = $request->all();
        $fullData['creator_id'] = auth()->id();
        Router::create($fullData);

        return redirect()
            ->route('edc.routers.index', ['ministry' => $request->ministry_id])
            ->with('success', 'Router added successfully!');
    }



     public function show(Router $router)
    {
        $router->load(['ministry', 'manager', 'creator.isp', 'confirmations.user', 'connectedDevices']);
        $latestTelemetry = $router->telemetry()->latest('created_at')->first();
        $previousRouter = Router::where('id', '<', $router->id)->orderBy('id', 'desc')->first();
        $nextRouter = Router::where('id', '>', $router->id)->orderBy('id', 'asc')->first();
        $latestQcCheck = $router->confirmations()->whereIn('type', ['QC Passed', 'QC Failed'])->latest('created_at')->first();
        $lastInformTimestamp = $latestTelemetry ? $latestTelemetry->created_at->toIso8601String() : null;

        return view('edcpanel.routers.show', compact('router', 'latestTelemetry', 'previousRouter', 'nextRouter', 'latestQcCheck', 'lastInformTimestamp'));
    }

    /**
     * Handle the QC submission from the form.
     */
 public function submitQc(Request $request, Router $router)
    {
        if (!auth()->user()->hasAnyRole(['supervisor', 'super_admin'])) {
            abort(403, 'This action is unauthorized.');
        }
        $validated = $request->validate(['qc_status' => 'required|in:yes,no']);
        $router->confirmations()->create([
            'user_id' => auth()->id(),
            'type' => ($validated['qc_status'] === 'yes') ? 'QC Passed' : 'QC Failed',
        ]);
        return back()->with('success', 'QC status updated successfully.');
    }



    public function graph(Router $router)
    {
        $latestTelemetry = DB::table('router_telemetry')
            ->where('router_id', $router->id)->latest()->first();

        return view('edcpanel.routers.graph', compact('router', 'latestTelemetry'));
    }

    // --- [NEW] ---
    // This method handles the search from the sidebar on the details page.
  public function showByEdcSlNo(Request $request)
    {
        $request->validate(['edc_sl_no' => 'required|string|max:255']);
        $router = Router::where('edc_book_sl_no', $request->input('edc_sl_no'))->first();
        if ($router) {
            return redirect()->route('edc.routers.show', $router->id);
        }
        return back()->with('error', 'Router with that EDC SL No not found.');
    }

// public function getTelemetryData(Request $request, Router $router)
// {
//     $request->validate([
//         'start_date' => 'required|date_format:Y-m-d',
//         'end_date'   => 'required|date_format:Y-m-d|after_or_equal:start_date'
//     ]);

//     $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
//     $endDate   = Carbon::parse($request->input('end_date'))->endOfDay();

//     $sessionsInRange = RouterTelemetry::where('router_id', $router->id)
//         ->whereBetween('created_at', [$startDate, $endDate])
//         ->orderBy('created_at', 'asc')
//         ->get();

//     $sessionData   = [];
//     $totalDownload = 0;
//     $totalUpload   = 0;

//     for ($i = 1; $i < $sessionsInRange->count(); $i++) {
//         $current  = $sessionsInRange[$i];
//         $previous = $sessionsInRange[$i - 1];

//         // --- START: NEW RATE CALCULATION LOGIC ---
//         $downloadDiff = $current->bytes_received - $previous->bytes_received;
//         $uploadDiff   = $current->bytes_sent - $previous->bytes_sent;

//         // Handle counter reset on reboot
//         if ($downloadDiff < 0) { $downloadDiff = $current->bytes_received; }
//         if ($uploadDiff < 0) { $uploadDiff = $current->bytes_sent; }

//         $totalDownload += $downloadDiff;
//         $totalUpload   += $uploadDiff;

//         // Calculate the time difference in seconds between the two data points
//         $timeDiffSeconds = $current->created_at->diffInSeconds($previous->created_at);

//         // Avoid division by zero if polls are too fast
//         if ($timeDiffSeconds === 0) continue;

//         // Calculate rate in Kilobytes per second (KB/s)
//         $downloadRate = ($downloadDiff / $timeDiffSeconds) / 1024;
//         $uploadRate   = ($uploadDiff / $timeDiffSeconds) / 1024;
//         // --- END: NEW RATE CALCULATION LOGIC ---

//         $sessionData[] = [
//             'timestamp'            => $current->created_at->toIso8601String(),
//             'download_rate_kbps'   => round($downloadRate, 2), // Send the rate to the frontend
//             'upload_rate_kbps'     => round($uploadRate, 2),   // Send the rate to the frontend
//             'session_time_minutes' => round($current->uptime_seconds / 60, 2)
//         ];
//     }

//     return response()->json([
//         'totals'   => ['download' => $totalDownload, 'upload' => $totalUpload],
//         'sessions' => $sessionData
//     ]);
// }





// In app/Http/Controllers/RouterController.php

public function getTelemetryData(Request $request, Router $router)
{
    $request->validate([
        'start_date' => 'required|date_format:Y-m-d',
        'end_date'   => 'required|date_format:Y-m-d|after_or_equal:start_date'
    ]);

    $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
    $endDate   = Carbon::parse($request->input('end_date'))->endOfDay();

    $sessionsInRange = RouterTelemetry::where('router_id', $router->id)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->orderBy('created_at', 'asc')
        ->get();

    $sessionData   = [];
    $totalDownload = 0;
    $totalUpload   = 0;

    for ($i = 1; $i < $sessionsInRange->count(); $i++) {
        $current  = $sessionsInRange[$i];
        $previous = $sessionsInRange[$i - 1];

        $downloadDiff = $current->bytes_received - $previous->bytes_received;
        $uploadDiff   = $current->bytes_sent - $previous->bytes_sent;

        if ($downloadDiff < 0) { $downloadDiff = $current->bytes_received; }
        if ($uploadDiff < 0) { $uploadDiff = $current->bytes_sent; }

        $totalDownload += $downloadDiff;
        $totalUpload   += $uploadDiff;

        $timeDiffSeconds = $current->created_at->diffInSeconds($previous->created_at);
        if ($timeDiffSeconds === 0) continue;

        $downloadRate = ($downloadDiff / $timeDiffSeconds) / 1024;
        $uploadRate   = ($uploadDiff / $timeDiffSeconds) / 1024;

        $sessionData[] = [
            'timestamp'            => $current->created_at->toIso8601String(),
            'download_rate_kbps'   => round($downloadRate, 2),
            'upload_rate_kbps'     => round($uploadRate, 2),
            'session_time_minutes' => round($current->uptime_seconds / 60, 2)
        ];
    }

    $outages = RouterOutage::where('router_id', $router->id)
        ->where('outage_started_at', '<=', $endDate)
        ->where(function ($q) use ($startDate) {
            $q->where('outage_ended_at', '>=', $startDate)->orWhereNull('outage_ended_at');
        })
        ->get(['outage_started_at', 'outage_ended_at']);

    return response()->json([
        'totals'   => ['download' => $totalDownload, 'upload' => $totalUpload],
        'sessions' => $sessionData,
        'outages'  => $outages
    ]);
}

 public function getLatestData(Router $router)
    {
        $latestTelemetry = $router->telemetry()->latest('created_at')->first();
        return response()->json([
            'router' => $router->fresh(),
            'telemetry' => $latestTelemetry,
        ]);
    }


    // public function showByMac(string $mac)
    // {
    //     $hex = strtoupper(preg_replace('/[^A-Fa-f0-9]/', '', $mac));
    //     if (strlen($hex) !== 12) {
    //         abort(404, 'Invalid MAC format.');
    //     }
    //     $pretty = implode(':', str_split($hex, 2)); // AA:BB:CC:DD:EE:FF

    //     $router = Router::where('mac_address', $pretty)->firstOrFail();
    //     return $this->show($router); // reuse the same view/data prep
    // }

public function showByMac(string $mac)
{
    // 1. Normalize the user's input (e.g., 'd8-44-89-0b-0f-cd' -> 'd844890b0fcd')
    $normalizedMac = Router::normalizeMacAddress($mac);

    if (!$normalizedMac || strlen($normalizedMac) !== 12) {
        abort(404, 'Invalid MAC format provided.');
    }

    // 2. Search directly against the new, indexed 'mac_address_normalized' column.
    // This is very fast and format-agnostic.
    $router = Router::where('mac_address_normalized', $normalizedMac)->firstOrFail();

    // 3. Reuse the existing 'show' method to display the found router.
    return $this->show($router);
}

    public function showByMacQuery(Request $request)
    {
        $mac = (string) $request->query('mac', '');
        return $this->showByMac($mac);
    }

    public function fetchLiveData(Router $router)
    {
        try {
            FetchRouterDataJob::dispatch($router);
            return response()->json(['ok' => true, 'message' => 'Refresh requested.']);
        } catch (\Throwable $e) {
            Log::error("fetchLiveData() dispatch failed for router #{$router->id}: {$e->getMessage()}");
            return response()->json(['ok' => false, 'error' => 'Failed to dispatch refresh job.'], 500);
        }
    }




    public function getLiveData(Router $router)
    {
        $updatedRouter    = Router::find($router->id);
        $liveData         = DB::table('router_telemetry')->where('router_id', $router->id)->latest()->first();
        $connectedDevices = DB::table('connected_devices')->where('router_id', $router->id)->get();

        if ($liveData) {
            return response()->json([
                'status'    => 'success',
                'router'    => $updatedRouter,
                'telemetry' => $liveData,
                'devices'   => $connectedDevices,
            ]);
        }
        return response()->json(['status' => 'no_data']);
    }

    public function startSpeedTest(Router $router)
    {
        CalculateRouterSpeedJob::dispatch($router);
        return response()->json(['message' => 'Speed test initiated.']);
    }

    public function getSpeedTestResult(Router $router)
    {
        $result = Cache::get("speed_result_{$router->id}");
        return response()->json($result ?? ['status' => 'pending']);
    }

    public function getUptimeSeries(Request $request, Router $router)
    {
        $startOfPeriod = now()->subDays(6)->startOfDay(); // Last 7 days
        $endOfPeriod = now();

        $outages = RouterOutage::where('router_id', $router->id)
            ->where('outage_started_at', '<', $endOfPeriod)
            ->where(function ($q) use ($startOfPeriod) {
                $q->where('outage_ended_at', '>', $startOfPeriod)->orWhereNull('outage_ended_at');
            })
            ->orderBy('outage_started_at')->get();

        $series = [];
        $cursor = $startOfPeriod->copy();

        foreach ($outages as $outage) {
            $outageStart = $outage->outage_started_at;
            $outageEnd = $outage->outage_ended_at ?? $endOfPeriod;

            if ($cursor->lt($outageStart)) {
                $series[] = ['x' => 'Status', 'y' => [$cursor->valueOf(), $outageStart->valueOf()], 'fillColor' => '#16a34a']; // Online
            }
            $series[] = ['x' => 'Status', 'y' => [$outageStart->valueOf(), $outageEnd->valueOf()], 'fillColor' => '#ef4444']; // Offline
            $cursor = $outageEnd->copy();
        }
        if ($cursor->lt($endOfPeriod)) {
            $series[] = ['x' => 'Status', 'y' => [$cursor->valueOf(), $endOfPeriod->valueOf()], 'fillColor' => '#16a34a']; // Online
        }

        return response()->json($series);
    }
public function qosIndex(Request $request)
{
    // --- 1. Validate incoming filter parameters ---
    $request->validate([
        'ministry' => ['nullable', 'integer', 'exists:ministries,id'],
        'status'   => ['nullable', 'string', 'in:online,offline'],
        'q'        => ['nullable', 'string', 'max:100'],
        'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
    ]);

    // --- 2. Build the Base Query ---
    // --- 2. Build the Base Query ---
    $user = auth()->user();
    $query = Router::query();

    // --- 3. Apply Scoping and Filters ---

    // ======================== [ START: NEW CODE ] ========================
    // Scope for Project Admins by ISP
    if ($user->hasRole('project_admin') && $user->isp_id) {
        $userIspId = $user->isp_id;
        $query->whereHas('creator', function ($q) use ($userIspId) {
            $q->where('isp_id', $userIspId);
        });
    }

    elseif ($user->hasRole('project_supervisor')) {
        $projectAdmin = $user->creator;
        if ($projectAdmin && $projectAdmin->isp_id) {
            $ispId = $projectAdmin->isp_id;
            $query->whereHas('creator', fn($q) => $q->where('isp_id', $ispId));
        } else {
            $query->whereRaw('1 = 0');
        }
    }

    elseif ($user->hasRole('project_manager')) {
        $projectAdmin = $user->creator; // Get the manager's creator (the project_admin)
        if ($projectAdmin && $projectAdmin->isp_id) {
            $ispId = $projectAdmin->isp_id;
            $query->whereHas('creator', fn($q) => $q->where('isp_id', $ispId));
        } else {
            // If manager isn't properly linked to an ISP, show nothing
            $query->whereRaw('1 = 0');
        }
    }
    // ========================= [ END: NEW CODE ] =========================
    // Scope for other non-super-admins
    elseif (!$user->hasAnyRole(['super_admin', 'admin', 'supervisor'])) {
        $ministryIds = $user->ministries()->pluck('ministries.id');
        $query->whereIn('ministry_id', $ministryIds);
    }

    // =================================================================
    // === [THE FIX IS HERE] - Filter by the selected ministry       ===
    // =================================================================
    if ($request->filled('ministry')) {
        $query->where('ministry_id', $request->input('ministry'));
    }
    // =================================================================

    // Apply other user-selected filters
    if ($request->filled('status')) {
        $query->where('tr069_status', $request->input('status'));
    }
    if ($request->filled('q')) {
        $searchTerm = $request->input('q');
        $query->where(fn($qBuilder) =>
            $qBuilder->where('institution_name', 'like', "%{$searchTerm}%")
                     ->orWhere('mac_address', 'like', "%{$searchTerm}%")
                     ->orWhere('edc_book_sl_no', 'like', "%{$searchTerm}%")
        );
    }

    // --- 4. Get Stats for the top card (using the filtered query) ---
    $statsQuery = clone $query;
    $onlineCount = $statsQuery->where('tr069_status', 'online')->count();
    $offlineCount = $statsQuery->where('tr069_status', 'offline')->count();
    $totalRouters = $statsQuery->count();

    // --- 5. Paginate the final query ---
    $perPage = $request->input('per_page', 10);
    $routers = $query->latest('created_at')->paginate($perPage)->withQueryString();

    // --- 6. Return the view with all necessary data ---
    return view('edcpanel.qos.index', compact(
        'routers',
        'onlineCount',
        'offlineCount',
        'totalRouters'
    ));
}


  public function liveGraph(Router $router)
    {
        return view('edcpanel.routers.live-graph', compact('router'));
    }




//    public function getLiveBandwidth(Request $request, Router $router, GenieAcsService $acs)
// {
//     try {
//         $acs->refreshDeviceParameters($router->genieacs_id);
//         sleep(2); // allow refresh
//         $deviceData = $acs->getSingleDeviceData($router->genieacs_id);
//         if (!$deviceData) {
//             return response()->json(['error' => 'No device data'], 404);
//         }

//         $get = fn($p) => GenieAcsService::getParam($deviceData, $p);
//         $bytesSent = (int) ($get('WANDevice.1.WANCommonInterfaceConfig.TotalBytesSent') ?? 0);
//         $bytesReceived = (int) ($get('WANDevice.1.WANCommonInterfaceConfig.TotalBytesReceived') ?? 0);

//         return response()->json([
//             'timestamp'      => now()->valueOf(),
//             'bytes_sent'     => $bytesSent,
//             'bytes_received' => $bytesReceived
//         ]);
//     } catch (\Throwable $e) {
//         return response()->json(['error' => $e->getMessage()], 500);
//     }
// }

// public function getLiveBandwidth(Request $request, Router $router, GenieAcsService $acs)
// {
//     try {
//         // --- START: CORRECTION ---
//         // We must use findActiveDeviceForRouter to ensure we get the correct, live session ID
//         $device = $acs->findActiveDeviceForRouter($router);

//         if (!$device || empty($device['_id'])) {
//             return response()->json(['error' => 'Device not found on ACS.'], 404);
//         }

//         // This method does not exist. We just need the data. The 'directAcsPoll' already gets it.
//         // We will directly use the $device object we just fetched.
//         $deviceData = $device;
//         // --- END: CORRECTION ---

//         if (!$deviceData) {
//             return response()->json(['error' => 'No device data'], 404);
//         }

//         $get = fn($p) => GenieAcsService::getParam($deviceData, $p);

//         // Use the reliable standardized paths from the provision script
//         $bytesSent = (int) ($get('Device.X_EDCPanel.BytesSent') ?? 0);
//         $bytesReceived = (int) ($get('Device.X_EDCPanel.BytesReceived') ?? 0);

//         return response()->json([
//             'timestamp'      => now()->valueOf(),
//             'bytes_sent'     => $bytesSent,
//             'bytes_received' => $bytesReceived,
//         ]);
//     } catch (\Throwable $e) {
//         Log::error("getLiveBandwidth failed for Router #{$router->id}: {$e->getMessage()}");
//         return response()->json(['error' => 'Server Error'], 500);
//     }
// }

    public function directAcsPoll(Router $router, GenieAcsService $acs)
    {
        Log::info("--- [Live Poll Debug] Starting poll for Router #{$router->id} ---");

        $deviceData = $acs->findActiveDeviceForRouter($router);

        if (!$deviceData) {
            Log::error("[Live Poll Debug] FAILED: Device not found on ACS for Router #{$router->id}.");
            return response()->json(['status' => 'error', 'message' => 'Device not found on ACS.'], 404);
        }

        // We manually inject the correct client count into the response for the frontend.
        // This avoids complex JS logic and keeps the frontend simple.
        $connectedClientsCount = GenieAcsService::getConnectedClientsCount($deviceData);
        Arr::set($deviceData, 'InternetGatewayDevice.LANDevice.1.Hosts.HostNumberOfEntries._value', $connectedClientsCount);

        Log::info("[Live Poll Debug] Final Corrected Client Count: {$connectedClientsCount}");

        return response()->json(['status' => 'success', 'data' => $deviceData]);
    }

    /**
     * A non-blocking API endpoint to trigger a refresh task on the ACS.
     */
    // public function refreshAcsObject(Router $router, GenieAcsService $acs)
    // {
    //     // Ensure we have the latest genieacs_id before sending the command
    //     $device = $acs->findActiveDeviceForRouter($router);
    //     if (!$device || empty($device['_id'])) {
    //         return response()->json(['message' => 'Device not found, cannot send refresh command.'], 404);
    //     }

    //     $success = $acs->triggerRefresh($device['_id']);

    //     return response()->json(['message' => $success ? 'Refresh command sent to device.' : 'Failed to send refresh command.']);
    // }

        public function refreshAcsObject(Router $router, GenieAcsService $acs)
    {
        $device = $acs->findActiveDeviceForRouter($router);
if (!$device || empty($device['_id'])) {
    return response()->json(['message' => 'Device not found, cannot send refresh command.'], 404);
}
$ok = $acs->triggerRefresh($device['_id'], $device); // pass $device so it can choose the right root
return response()->json(['message' => $ok ? 'Refresh command sent to device.' : 'Failed to send refresh command.']);

    }



}
