<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProjectManagerController extends Controller
{
    public function __construct()
    {

        // Must be authenticated and activated to access any of these methods
        $this->middleware(['auth', 'activated']);

        // Use the permissions we have defined in the PermissionSeeder
        $this->middleware('permission:user.view.any')->only('index');
        $this->middleware('permission:user.create')->only(['create', 'store']);
        $this->middleware('permission:user.activate')->only('toggleActivation');
    }


    /**
     * Display a list of Project Managers with filtering.
     */
     public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
            'division' => ['nullable', 'string'],
            'district' => ['nullable', 'string'],
            'upazila' => ['nullable', 'string'],
            'union' => ['nullable', 'string'],
        ]);

        // --- THIS IS THE KEY CHANGE ---
        // We now eagerly load the 'creator' (the Project Admin) and their associated 'isp'
        $query = User::role('project_manager')->with('creator.isp')->latest();
        $user = auth()->user();

        // ======================== [ START: NEW CODE ] ========================
        // If the logged-in user is a Project Admin, only show managers they created.
        if (auth()->user()->hasRole('project_admin')) {
            $query->where('created_by_user_id', auth()->id());
        }
        elseif ($user->hasRole('project_supervisor')) {
            $projectAdmin = $user->creator; // Get the supervisor's creator (the project_admin)
            if ($projectAdmin && $projectAdmin->isp_id) {
                $ispId = $projectAdmin->isp_id;
                // Filter for managers whose creator has the same ISP ID.
                $query->whereHas('creator', function ($q) use ($ispId) {
                    $q->where('isp_id', $ispId);
                });
            } else {
                // If the supervisor isn't properly linked to an ISP, show nothing.
                $query->whereRaw('1 = 0');
            }
        }

        // --- Apply Filters ---
        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }
        if ($request->filled('division')) {
            $query->where('division', $request->input('division'));
        }
        if ($request->filled('district')) {
            $query->where('district', $request->input('district'));
        }
        if ($request->filled('upazila')) {
            $query->where('upazila', $request->input('upazila'));
        }
        if ($request->filled('union')) {
            $query->where('union', $request->input('union'));
        }
        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            $query->where(function ($subQuery) use ($searchTerm) {
                $subQuery->where('name', 'like', "%{$searchTerm}%")
                         ->orWhere('username', 'like', "%{$searchTerm}%")
                         // Now we can search by the creator's ISP name as well
                         ->orWhereHas('creator.isp', fn($q) => $q->where('name', 'like', "%{$searchTerm}%"));
            });
        }

        $perPage = $request->input('per_page', 10);
        $projectManagers = $query->paginate($perPage)->withQueryString();

        // Fetch data for filter dropdowns
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.project-managers.index', compact(
            'projectManagers', 'divisions', 'districts', 'upazilas', 'unions'
        ));
    }


    /**
     * Show the form for creating a new Project Manager.
     */
     public function create()
    {
       $projectAdmins = collect(); // Initialize an empty collection

        // If the logged-in user is a Super Admin, fetch all Project Admins for the dropdown.
        if (auth()->user()->hasRole('super_admin')) {
            $projectAdmins = User::role('project_admin')->with('isp')->get();
        }

        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.project-managers.create', compact('projectAdmins', 'divisions', 'districts', 'upazilas', 'unions'));
    }


    /**
     * Store a newly created Project Manager in storage.
     */
     public function store(Request $request)
    {
        $data = $request->validate([
            'project_admin_id'  => ['required', 'integer', 'exists:users,id'],
            'name'              => ['required', 'string', 'max:191'],
            'username'          => ['required', 'string', 'max:191', 'unique:users,username'],
            'email'             => ['required', 'email', 'max:191', 'unique:users,email'],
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

        $password = \Illuminate\Support\Str::password(10);

        $user = User::create([
            'name'              => $data['name'],
            'username'          => $data['username'],
            'email'             => $data['email'],
            'mobile_number'     => $data['mobile_number'],
            'whatsapp_number'   => $data['whatsapp_number'],
            'password'          => Hash::make($password),
            'password_plain'    => $password,
            'is_active'         => true,
            'created_by_user_id'=> $data['project_admin_id'],
            'division'          => $data['division'],
            'district'          => $data['district'],
            'upazila'           => $data['upazila'],
            'union'             => $data['union'],
            'village'           => $data['village'],
            'address_direction' => $data['address_direction'],
            'latitude'          => $data['latitude'],
            'longitude'         => $data['longitude'],
        ]);

        $user->assignRole('project_manager');

        return redirect()->route('edc.project-managers.index')
            ->with('success', 'Project Manager created successfully. Password is: ' . $password);
    }


    /**
     * Toggle the activation status of a Project Manager.
     */
    public function toggleActivation(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot change your own activation state.');
        }
        if (!$user->hasRole('project_manager')) {
            return back()->with('error', 'This action is only for Project Managers.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', $user->is_active ? 'Manager has been activated.' : 'Manager has been suspended.');
    }
}
