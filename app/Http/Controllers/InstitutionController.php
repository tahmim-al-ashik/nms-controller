<?php
//InstitutionController/Ministry Controller
namespace App\Http\Controllers;
use App\Models\Router;
use App\Models\Ministry;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class InstitutionController extends Controller
{
    public function __construct()
    {
//        $this->middleware(['auth','activated']);

        $this->middleware(['auth','activated']);

        // Use the correct, standardized permission names from your seeder
        $this->middleware('permission:institution.view.any')->only('index');
        $this->middleware('permission:institution.create')->only(['create', 'store']);
        $this->middleware('permission:institution.update')->only(['edit', 'update']);
        $this->middleware('permission:institution.delete')->only('destroy');

    }

    /**
     * Display the institution summary page with dynamic charts and filters.
     */
    // public function index(Request $request)
    // {
    //     // --- 1. Validate incoming filter parameters ---
    //     $request->validate([
    //         'manager'  => ['nullable', 'integer', 'exists:users,id'],
    //         'status'   => ['nullable', 'string', 'in:active,pending,inactive'],
    //         'division' => ['nullable', 'string', 'max:191'],
    //         'district' => ['nullable', 'string', 'max:191'],
    //         'upazila'  => ['nullable', 'string', 'max:191'],
    //         'union'    => ['nullable', 'string', 'max:191'],
    //         'q'        => ['nullable', 'string', 'max:100'],
    //         'per_page' => ['nullable', 'integer', 'in:10,25,50'],
    //     ]);

    //     // --- 2. Build the Base Query with Role Scoping ---
    //     $user = auth()->user();
    //     $query = Router::query();

    //     // If the user is not a Super Admin, scope the query to only their assigned ministries.
    //     if (!$user->hasRole('super_admin')) {
    //         $ministryIds = $user->ministries()->pluck('ministries.id');
    //         $query->whereIn('ministry_id', $ministryIds);
    //     }

    //     // --- 3. Calculate Chart Statistics from the Scoped Query ---
    //     $totalDataEntry = (clone $query)->count();
    //     $dataEntryComplete = (clone $query)->whereNotNull('institution_name')->count();
    //     $dataEntryPending = $totalDataEntry - $dataEntryComplete;

    //     $percentComplete = $totalDataEntry > 0 ? round(($dataEntryComplete / $totalDataEntry) * 100, 2) : 0;
    //     $percentPending = 100 - $percentComplete;

    //     // --- 4. Apply Filters to the Main Query for the Table ---
    //     $query->with(['ministry', 'manager']); // Eager load relationships for the table

    //     if ($request->filled('manager')) {
    //         $query->where('manager_id', $request->input('manager'));
    //     }
    //     if ($request->filled('status')) {
    //         $statusMap = [
    //             'active' => ['online'],
    //             'inactive' => ['offline'],
    //             'pending' => ['pending', 'unreachable', 'error', 'unknown'],
    //         ];
    //         if (isset($statusMap[$request->input('status')])) {
    //             $query->whereIn('tr069_status', $statusMap[$request->input('status')]);
    //         }
    //     }
    //     if ($request->filled('division')) {
    //         $query->where('division', $request->input('division'));
    //     }
    //     if ($request->filled('district')) {
    //         $query->where('district', $request->input('district'));
    //     }
    //     if ($request->filled('upazila')) {
    //         $query->where('upazila', $request->input('upazila'));
    //     }
    //     if ($request->filled('union')) {
    //         $query->where('union', $request->input('union'));
    //     }
    //     if ($request->filled('q')) {
    //         $searchTerm = $request->input('q');
    //         $query->where(fn($qBuilder) =>
    //             $qBuilder->where('institution_name', 'like', "%{$searchTerm}%")
    //                      ->orWhere('edc_book_sl_no', 'like', "%{$searchTerm}%")
    //                      ->orWhere('emis_code', 'like', "%{$searchTerm}%")
    //         );
    //     }

    //     // --- 5. Fetch Data for Filter Dropdowns ---
    //     $managers = User::role(['project_manager', 'ministry_manager'])->orderBy('name')->get();
    //     $divisions = DB::table('divisions')->orderBy('name')->get();
    //     $districts = DB::table('districts')->orderBy('name')->get();
    //     $upazilas = DB::table('upazilas')->orderBy('name')->get();
    //     $unions = DB::table('unions')->orderBy('name')->get();

    //     // --- 6. Paginate Results and Pass Data to View ---
    //     $perPage = $request->input('per_page', 10);
    //     $institutions = $query->latest('created_at')->paginate($perPage)->withQueryString();

    //     return view('edcpanel.institutions.index', compact(
    //         'institutions', 'managers', 'divisions', 'districts', 'upazilas', 'unions',
    //         'totalDataEntry', 'dataEntryComplete', 'dataEntryPending', 'percentComplete', 'percentPending'
    //     ));
    // }


     public function index(Request $request)
    {
        // --- 1. Validate incoming filter parameters ---
        $request->validate([
            'ministry' => ['nullable', 'integer', 'exists:ministries,id'], // <-- Added validation for ministry
            'manager'  => ['nullable', 'integer', 'exists:users,id'],
            'status'   => ['nullable', 'string', 'in:active,pending,inactive'],
            'division' => ['nullable', 'string', 'max:191'],
            'district' => ['nullable', 'string', 'max:191'],
            'upazila'  => ['nullable', 'string', 'max:191'],
            'union'    => ['nullable', 'string', 'max:191'],
            'q'        => ['nullable', 'string', 'max:100'],
             'per_page' => ['nullable', 'in:10,25,50,100,500,-1'],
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
        // === [THE FIX IS HERE] - Filter by the selected ministry first ===
        // =================================================================
        if ($request->filled('ministry')) {
            $query->where('ministry_id', $request->input('ministry'));
        }
        // ======================== [END OF FIX] ===========================

        // --- 4. Create a clone of the query for chart stats BEFORE pagination ---
        $statsQuery = clone $query;

        // --- 5. Apply all other user-selected filters to the main query ---
        $query->with(['ministry', 'manager']); // Eager load for performance

        if ($request->filled('manager')) { $query->where('manager_id', $request->input('manager')); }
        if ($request->filled('status')) {
            $statusMap = [
                'active' => ['online'],
                'inactive' => ['offline'],
                'pending' => ['pending', 'unreachable', 'error', 'unknown'],
            ];
            if (isset($statusMap[$request->input('status')])) {
                $query->whereIn('tr069_status', $statusMap[$request->input('status')]);
            }
        }
        if ($request->filled('division')) { $query->where('division', $request->input('division')); }
        if ($request->filled('district')) { $query->where('district', $request->input('district')); }
        if ($request->filled('upazila')) { $query->where('upazila', $request->input('upazila')); }
        if ($request->filled('union')) { $query->where('union', $request->input('union')); }
        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            $query->where(fn($qBuilder) =>
                $qBuilder->where('institution_name', 'like', "%{$searchTerm}%")
                         ->orWhere('edc_book_sl_no', 'like', "%{$searchTerm}%")
                         ->orWhere('emis_code', 'like', "%{$searchTerm}%")
            );
        }


        // --- 6. Calculate Chart Statistics using the cloned query ---
        $totalDataEntry = $statsQuery->count();
        $dataEntryComplete = $statsQuery->whereNotNull('institution_name')->count();
        $dataEntryPending = $totalDataEntry - $dataEntryComplete;

        $percentComplete = $totalDataEntry > 0 ? round(($dataEntryComplete / $totalDataEntry) * 100, 2) : 0;
        $percentPending = 100 - $percentComplete;


        // --- 7. Fetch Data for Filter Dropdowns ---
        $managers = User::role(['project_manager', 'ministry_manager'])->orderBy('name')->get();
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        // --- 8. Paginate Main Query Results ---
       $perPage = $request->input('per_page', 25); // Set a reasonable default like 25
    
    if ($perPage == -1) {
        // If user selected "Show All", use get() without pagination.
        // We also manually create a LengthAwarePaginator so the view doesn't break.
        $allInstitutions = $query->latest('created_at')->get();
        $institutions = new \Illuminate\Pagination\LengthAwarePaginator($allInstitutions, $allInstitutions->count(), -1);
    } else {
        // Otherwise, paginate normally with the selected number of items.
        $institutions = $query->latest('created_at')->paginate($perPage)->withQueryString();
    }
        // $institutions = $query->latest('created_at')->paginate($perPage)->withQueryString();

        return view('edcpanel.institutions.index', compact(
            'institutions', 'managers', 'divisions', 'districts', 'upazilas', 'unions',
            'totalDataEntry', 'dataEntryComplete', 'dataEntryPending', 'percentComplete', 'percentPending'
        ));
    }



    public function create(Request $request)
    {
        // Validate that if a ministry is passed, it exists. It's no longer required.
        $request->validate(['ministry' => 'nullable|integer|exists:ministries,id']);

        // ** THE FIX IS HERE: Renamed variable to `$ministry` **
        // Find the ministry from the URL if it was passed
        $ministry = $request->has('ministry') ? Ministry::find($request->query('ministry')) : null;

        // Always fetch all ministries to populate the dropdown if needed
        $ministries = Ministry::orderBy('name')->get();

        // Fetch data for other dropdowns
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.institutions.create', compact('ministry', 'ministries', 'divisions', 'districts', 'upazilas', 'unions'));
    }




     public function store(Request $request)
    {
        $data = $request->all();
$data['mac_address_normalized'] = Router::normalizeMacAddress($request->input('mac_address'));
$request->merge($data); // Add the normalized mac to the request for validation
        
        // Validate all the fields from the form
        $data = $request->validate([
            'ministry_id' => ['required', 'integer', 'exists:ministries,id'],
            'institution_name' => ['required', 'string', 'max:255'],
            'internet_id' => ['required', 'string', 'max:255', 'unique:routers,internet_id'],
            'email' => ['nullable', 'email', 'max:255'],
            'connection_code' => ['required', 'string', 'max:255'],
            'edc_book_sl_no' => ['nullable', 'string', 'max:255'],
            'pop_code' => ['required', 'string', 'max:255'],
            'has_electricity' => ['required', 'boolean'],
            'emis_code' => ['nullable', 'string', 'max:255'],
            'activation_date' => ['required', 'date'],
            'head_name' => ['required', 'string', 'max:255'],
            'head_mobile' => ['required', 'string', 'max:20'],
            'assistant_name' => ['nullable', 'string', 'max:255'],
            'assistant_mobile' => ['nullable', 'string', 'max:20'],
            'division' => ['required', 'string', 'max:191'],
            'district' => ['required', 'string', 'max:191'],
            'upazila' => ['required', 'string', 'max:191'],
            'union' => ['required', 'string', 'max:191'],
            'village' => ['required', 'string', 'max:191'],
            'address_direction' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
           'mac_address' => ['required', 'string'],
'mac_address_normalized' => ['required', 'string', 'unique:routers,mac_address_normalized'],
            'gateway' => ['nullable'],
            'subnet_mask' => ['nullable'],
            'dns_primary' => ['nullable'],
            'dns_secondary' => ['nullable'],
            'ipv4_address' => ['nullable'],
            'icmp_enabled' => ['required', 'boolean'],
            'router_model' => ['nullable', 'string', 'max:255'],
            'tj_box_quantity' => ['nullable', 'integer'],
            'patch_cord_quantity' => ['nullable', 'integer'],
            'comments' => ['nullable', 'string'],
        ]);

        $data['creator_id'] = auth()->id();
        $data['manager_id'] = auth()->id(); // Placeholder

        Router::create($data);

        return redirect()->route('edc.institutions.index', ['ministry' => $data['ministry_id']])
                         ->with('success', 'Institution created successfully.');
    }



public function update(Request $request, Router $institution)
    {

        $data = $request->all();
$data['mac_address_normalized'] = Router::normalizeMacAddress($request->input('mac_address'));
$request->merge($data);
        $data = $request->validate([
            'ministry_id' => ['required', 'integer', 'exists:ministries,id'],
            'institution_name' => ['required', 'string', 'max:255'],
            'internet_id' => ['required', 'string', 'max:255', Rule::unique('routers')->ignore($institution->id)],
            'email' => ['nullable', 'email', 'max:255'],
            'connection_code' => ['required', 'string', 'max:255'],
            'edc_book_sl_no' => ['nullable', 'string', 'max:255'],
            'pop_code' => ['required', 'string', 'max:255'],
            'has_electricity' => ['required', 'boolean'],
            'emis_code' => ['nullable', 'string', 'max:255'],
            'activation_date' => ['required', 'date'],
            'head_name' => ['required', 'string', 'max:255'],
            'head_mobile' => ['required', 'string', 'max:20'],
            'assistant_name' => ['nullable', 'string', 'max:255'],
            'assistant_mobile' => ['nullable', 'string', 'max:20'],
            'division' => ['required', 'string', 'max:191'],
            'district' => ['required', 'string', 'max:191'],
            'upazila' => ['required', 'string', 'max:191'],
            'union' => ['required', 'string', 'max:191'],
            'village' => ['required', 'string', 'max:191'],
            'address_direction' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'mac_address' => ['required', 'string'],
'mac_address_normalized' => ['required', 'string', Rule::unique('routers')->ignore($institution->id)],
            'gateway' => ['nullable'],
            'subnet_mask' => ['nullable'],
            'dns_primary' => ['nullable'],
            'dns_secondary' => ['nullable'],
            'ipv4_address' => ['nullable'],
            'icmp_enabled' => ['required', 'boolean'],
            'router_model' => ['nullable', 'string', 'max:255'],
            'tj_box_quantity' => ['nullable', 'integer'],
            'patch_cord_quantity' => ['nullable', 'integer'],
            'comments' => ['nullable', 'string'],
        ]);

        $institution->update($data);

        return redirect()->route('edc.institutions.index')->with('success', 'Institution updated successfully.');
    }


     public function edit(Router $institution)
    {
        $ministry = $institution->ministry;
        $ministries = Ministry::orderBy('name')->get();
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.institutions.edit', compact('institution', 'ministry', 'ministries', 'divisions', 'districts', 'upazilas', 'unions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Router  $institution
     * @return \Illuminate\Http\Response
     */


     public function destroy(Router $institution)
    {
        $institution->delete();
        return back()->with('success', 'Institution deleted successfully.');
    }

     public function toggleActivation(Router $institution)
    {
        // This ensures only authorized users can perform this action
        if (!auth()->user()->hasAnyRole(['super_admin', 'project_admin'])) {
            abort(403, 'You do not have permission to change activation status.');
        }

        // Simple logic to flip the status
        $institution->update([
            'is_active' => !$institution->is_active,
        ]);

        $status = $institution->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Institution has been successfully {$status}.");
    }

   public function downloadPdf(Router $institution)
    {
        // Eager load the relationships needed for the PDF
        $institution->load('ministry', 'creator.isp');

        $pdf = Pdf::loadView('edcpanel.institutions.pdf', compact('router'));

        $fileName = Str::slug($institution->institution_name ?? 'institution') . '-' . now()->format('d-m-Y-H_i_s') . '.pdf';

        return $pdf->download($fileName);
    }

    public function showBulkAddForm()
    {
        return view('edcpanel.institutions.bulk-add');
    }

 public function handleBulkAdd(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx'
        ]);

        // Create an instance of the import class
        $import = new InstitutionsImport(auth()->id());

        try {
            // Import the file using the instance
            $import->import($request->file('file'));

            // Check if there were any failures collected by the import class
            if ($import->failures()->isNotEmpty()) {
                $errorHtml = '<strong>Some rows failed to import:</strong><ul>';
                foreach ($import->failures() as $failure) {
                    $errorHtml .= "<li>Row {$failure->row()}: {$failure->errors()[0]} on attribute '{$failure->attribute()}'</li>";
                }
                $errorHtml .= '</ul>';
                return back()->with('error', $errorHtml);
            }

            return redirect()->route('edc.institutions.bulk.add.form')
                ->with('success', 'Institutions imported successfully!');

        } catch (ValidationException $e) {
            // This catches fundamental file-level validation issues
            $failures = $e->failures();
            $errorHtml = '<strong>Import failed due to validation errors:</strong><ul>';
            foreach ($failures as $failure) {
                $errorHtml .= "<li>Row {$failure->row()}: {$failure->errors()[0]} (Value: '" . ($failure->values()[$failure->attribute()] ?? '') . "')</li>";
            }
            $errorHtml .= '</ul>';

            return back()->with('error', $errorHtml);
        } catch (\Exception $e) {
            return back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }


    public function downloadTemplate()
{
    // This line looks for the file in your project's storage directory
    $path = storage_path('app/templates/institution_import_template.xlsx');

    // If the file doesn't exist, it stops and shows a 404 error
    if (!file_exists($path)) {
        abort(404, 'Template file not found.'); // This is what's happening
    }

    return response()->download($path);
}

}
