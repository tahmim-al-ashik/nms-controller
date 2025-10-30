<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB; // <-- Import DB Facade

class SupervisorController extends Controller
{

    public function __construct()
    {
        // Only Super Admins or Admins can access this controller's actions
        $this->middleware(['auth', 'activated', 'role:super_admin|admin']);
    }

    /**
     * Display a listing of the supervisors.
     */
   public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
        ]);

        // Start query for users with the 'supervisor' role and 'project_supervisor' role
        $query = User::role('supervisor')->latest();

        // --- Filter by Status ---
        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        // --- Handle search queries ---
        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            $query->where(function ($subQuery) use ($searchTerm) {
                $subQuery->where('name', 'like', "%{$searchTerm}%")
                         ->orWhere('username', 'like', "%{$searchTerm}%")
                         ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        $perPage = $request->input('per_page', 10);
        $supervisors = $query->paginate($perPage)->withQueryString();

        return view('edcpanel.supervisors.index', compact('supervisors'));
    }

    /**
     * Show the form for creating a new supervisor.
     */
     public function create()
    {
        // Fetch data for address dropdowns from your database
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        // Pass the variables to the view
        return view('edcpanel.supervisors.create', compact('divisions', 'districts', 'upazilas', 'unions'));
    }

    /**
     * Store a newly created supervisor in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'supervisor_name'   => ['required', 'string', 'max:191'],
            'username'          => ['required', 'string', 'max:191', 'unique:users,username'],
            'email'             => ['required', 'email', 'max:191', 'unique:users,email'],
            'password'          => ['required', 'string', 'min:8'],
            'mobile_number'     => ['required', 'string', 'max:20'],
            'whatsapp_number'   => ['required', 'string', 'max:20'],
            // Validation now checks for existence in the new tables
            'division'          => ['required', 'string', 'exists:divisions,name'],
            'district'          => ['required', 'string', 'exists:districts,name'],
            'upazila'           => ['required', 'string', 'exists:upazilas,name'],
            'union'             => ['required', 'string', 'exists:unions,name'],
            'village'           => ['required', 'string', 'max:191'],
            'address_direction' => ['required', 'string', 'max:255'],
            'latitude'          => ['required', 'numeric', 'between:-90,90'],
            'longitude'         => ['required', 'numeric', 'between:-180,180'],
        ]);

        $user = User::create([
            'name'              => $data['supervisor_name'],
            'username'          => $data['username'],
            'email'             => $data['email'],
            'password'          => Hash::make($data['password']),
            'password_plain'    => $data['password'],
            'mobile_number'     => $data['mobile_number'],
            'whatsapp_number'   => $data['whatsapp_number'],
            'division'          => $data['division'],
            'district'          => $data['district'],
            'upazila'           => $data['upazila'],
            'union'             => $data['union'],
            'village'           => $data['village'],
            'address_direction' => $data['address_direction'],
            'latitude'          => $data['latitude'],
            'longitude'         => $data['longitude'],
            'is_active'         => true,
        ]);

        $user->assignRole('supervisor');

        return redirect()->route('edc.supervisors.index')
                         ->with('success', 'Supervisor created successfully.');
    }
}
