<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProjectSupervisorController extends Controller
{
    public function __construct()
    {
        // Only Super Admins and Project Admins can access these pages
//        $this->middleware(['auth', 'activated', 'role:super_admin|project_admin']);

        $this->middleware(['auth', 'activated']);
        $this->middleware('permission:user.view.any')->only('index');
        $this->middleware('permission:user.create')->only(['create', 'store']);
    }

    /**
     * Display a listing of the project supervisors.
     * Super Admins see all supervisors.
     * Project Admins see only the supervisors they have created.
     */
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
        ]);

        // Start query for users with the 'project_supervisor' role
        $query = User::role('project_supervisor')->latest();

        // ** THIS IS THE KEY LOGIC FOR DATA SCOPING **
        // If the logged-in user is a Project Admin, only show supervisors they created.
        if (auth()->user()->hasRole('project_admin')) {
            $query->where('created_by_user_id', auth()->id());
        }
        // Super Admins will see all by default.

        // --- Apply Filters ---
        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            $query->where(function ($subQuery) use ($searchTerm) {
                $subQuery->where('name', 'like', "%{$searchTerm}%")
                         ->orWhere('username', 'like', "%{$searchTerm}%")
                         ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        $perPage = $request->input('per_page', 10);
        $projectSupervisors = $query->paginate($perPage)->withQueryString();

        return view('edcpanel.project-supervisors.index', compact('projectSupervisors'));
    }

    /**
     * Show the form for creating a new Project Supervisor.
     */
    public function create()
    {
        $projectAdmins = collect();

        // If the logged-in user is a Super Admin, fetch all Project Admins for the dropdown.
        if (auth()->user()->hasRole('super_admin')) {
            $projectAdmins = User::role('project_admin')->with('isp')->get();
        }

        // Fetch data for the address dropdowns
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.project-supervisors.create', compact('projectAdmins', 'divisions', 'districts', 'upazilas', 'unions'));
    }

    /**
     * Store a newly created Project Supervisor in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'project_admin_id'  => ['required', 'integer', 'exists:users,id'],
            'name'              => ['required', 'string', 'max:191'],
            'username'          => ['required', 'string', 'max:191', 'unique:users,username'],
            'email'             => ['required', 'email', 'max:191', 'unique:users,email'],
            'password'          => ['required', 'string', 'min:8'],
            'mobile_number'     => ['required', 'string', 'max:20'],
            'whatsapp_number'   => ['required', 'string', 'max:20'],
            'division'          => ['required', 'string', 'max:191'],
            'district'          => ['required', 'string', 'max:191'],
            'upazila'           => ['required', 'string', 'max:191'],
            'union'             => ['required', 'string', 'max:191'],
            'village'           => ['required', 'string', 'max:191'],
            'address_direction' => ['required', 'string', 'max:255'],
            'latitude'          => ['required', 'numeric', 'between:-90,90'],
            'longitude'         => ['required', 'numeric', 'between:-180,180'],
        ]);

        $user = User::create([
            'name'              => $data['name'],
            'username'          => $data['username'],
            'email'             => $data['email'],
            'password'          => Hash::make($data['password']),
            'password_plain'    => $data['password'],
            'is_active'         => true,
            'created_by_user_id'=> $data['project_admin_id'],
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
        ]);

        $user->assignRole('project_supervisor');

        return redirect()->route('edc.project-supervisors.index')
            ->with('success', 'Project Supervisor created successfully.');
    }
}

