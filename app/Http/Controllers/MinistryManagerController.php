<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ministry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MinistryManagerController extends Controller
{
    public function __construct()
    {
        // Only Super Admins and Ministry Admins can access this section
        $this->middleware(['auth', 'activated', 'role:super_admin|ministry_admin']);
    }


     public function index(Request $request)
    {
        $request->validate([
            'status'   => ['nullable', 'string', 'in:active,inactive'],
            'type'     => ['nullable', 'integer', 'exists:ministries,id'],
            'upazila'  => ['nullable', 'string', 'max:191'],
            'q'        => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
        ]);

        // Start query for users with the 'ministry_manager' role
        $query = User::role('ministry_manager')->with('ministries')->latest();

        // If the logged-in user is a Ministry Admin, only show managers they created.
        if (auth()->user()->hasRole('ministry_admin')) {
            $query->where('created_by_user_id', auth()->id());
        }

        // --- Apply Filters ---
        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }
        if ($request->filled('type')) {
            $query->whereHas('ministries', fn($q) => $q->where('ministries.id', $request->input('type')));
        }
        if ($request->filled('upazila')) {
            $query->where('upazila', $request->input('upazila'));
        }
        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            $query->where(fn($subQuery) => $subQuery->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('username', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%"));
        }

        $perPage = $request->input('per_page', 10);
        $ministryManagers = $query->paginate($perPage)->withQueryString();

        $ministries = Ministry::orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->distinct()->get(['name']);


        return view('edcpanel.ministry-managers.index', compact('ministryManagers', 'ministries', 'upazilas'));
    }


    /**
     * Show the form for creating a new Ministry Manager.
     */
  public function create()
    {
        $projectAdmins = collect();
        $ministries = collect();

        // Super Admins can select from any Project Admin
        if (auth()->user()->hasRole('super_admin')) {
            $projectAdmins = User::role('project_admin')->with('isp')->get();
        }

        // Ministry Admins can only assign from their own associated ministries
        if (auth()->user()->hasRole('ministry_admin')) {
            $ministries = auth()->user()->ministries()->orderBy('name')->get();
        } else {
            // For Super Admin, provide all ministries
            $ministries = Ministry::orderBy('name')->get();
        }

        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.ministry-managers.create', compact(
            'projectAdmins', 'ministries', 'divisions', 'districts', 'upazilas', 'unions'
        ));
    }

    /**
     * Store a newly created Ministry Manager in storage.
     */
     public function store(Request $request)
    {
        $data = $request->validate([
            'name'                => ['required', 'string', 'max:191'],
            'username'            => ['required', 'string', 'max:191', 'unique:users,username'],
            'password'            => ['required', 'string', 'min:8'],
            'mobile_number'       => ['required', 'string', 'max:20'],
            'whatsapp_number'     => ['required', 'string', 'max:20'],
            'email'               => ['required', 'email', 'max:191', 'unique:users,email'],
            'created_by_user_id'  => ['required', 'integer', 'exists:users,id'], // This will be the Ministry Admin's ID
            'assigned_ministries' => ['required', 'array', 'min:1'],
            'assigned_ministries.*' => ['integer', 'exists:ministries,id'],
            'division'            => ['required', 'string', 'max:191'],
            'district'            => ['required', 'string', 'max:191'],
            'upazila'             => ['required', 'string', 'max:191'],
            'union'               => ['required', 'string', 'max:191'],
            'village'             => ['required', 'string', 'max:191'],
            'address_direction'   => ['required', 'string', 'max:255'],
            'latitude'            => ['required', 'numeric', 'between:-90,90'],
            'longitude'           => ['required', 'numeric', 'between:-180,180'],
        ]);

        $user = User::create([
            'name'              => $data['name'],
            'username'          => $data['username'],
            'email'             => $data['email'],
            'password'          => Hash::make($data['password']),
            'password_plain'    => $data['password'],
            'mobile_number'     => $data['mobile_number'],
            'whatsapp_number'   => $data['whatsapp_number'],
            'created_by_user_id'=> $data['created_by_user_id'],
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

        $user->assignRole('ministry_manager');
        $user->ministries()->attach($data['assigned_ministries']);

        return redirect()->route('edc.ministry-managers.index')
                         ->with('success', 'Ministry Manager created successfully.');
    }

     public function getMinistryAdminsByProjectAdmin($projectAdminId)
    {
        // Ensure the user exists and has the correct role for security
        $projectAdmin = User::role('project_admin')->find($projectAdminId);

        if (!$projectAdmin) {
            return response()->json([], 404);
        }

        $ministryAdmins = User::role('ministry_admin')
            ->where('created_by_user_id', $projectAdminId)
            ->select('id', 'name', 'username') // Select only the data we need
            ->get();

        return response()->json($ministryAdmins);
    }
}
