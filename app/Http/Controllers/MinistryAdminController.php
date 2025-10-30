<?php

namespace App\Http\Controllers;

use App\Models\Ministry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MinistryAdminController extends Controller
{
    public function __construct()
    {
        // Ensure only authorized users can access this section
        $this->middleware(['auth', 'activated', 'role:super_admin|admin']);
    }

    /**
     * Display a listing of the ministry admins.
     */
    public function index(Request $request)
    {
        // --- Validation for incoming filter parameters ---
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50'],
            'category' => ['nullable', 'integer', 'exists:ministries,id'],
            'division' => ['nullable', 'string', 'exists:divisions,name'],
            'district' => ['nullable', 'string', 'exists:districts,name'],
            'upazila' => ['nullable', 'string', 'exists:upazilas,name'],
            'union' => ['nullable', 'string', 'exists:unions,name'],
        ]);

        // --- Start Query ---
        $query = User::role('ministry_admin')->with('ministries')->latest();

        // --- Apply Filters ---
        if ($request->filled('category')) {
            $query->whereHas('ministries', function ($q) use ($request) {
                $q->where('ministries.id', $request->input('category'));
            });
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
                         ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        // --- Handle Pagination ---
        $perPage = $request->input('per_page', 10);
        $ministryAdmins = $query->paginate($perPage)->withQueryString();

        // --- Fetch data for filter dropdowns ---
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.ministry-admins.index', compact(
            'ministryAdmins',
            'divisions',
            'districts',
            'upazilas',
            'unions'
        ));
    }

    /**
     * Show the form for creating a new Ministry Admin.
     */
    public function create()
    {
        $ministries = Ministry::orderBy('name')->get();
        $divisions = DB::table('divisions')->orderBy('name')->get();
        // Fetch other address data if you plan to make them dependent dropdowns
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        return view('edcpanel.ministry-admins.create', compact('ministries', 'divisions', 'districts', 'upazilas', 'unions'));
    }

    /**
     * Store a newly created Ministry Admin in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => ['required', 'string', 'max:191'],
            'username'          => ['required', 'string', 'max:191', 'unique:users,username'],
            'email'             => ['required', 'email', 'max:191', 'unique:users,email'],
            'password'          => ['required', 'string', 'min:8'],
            'mobile_number'     => ['required', 'string', 'max:20'],
            'whatsapp_number'   => ['required', 'string', 'max:20'],
            'ministry_id'       => ['required', 'integer', 'exists:ministries,id'],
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
            'name'              => $data['name'],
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
            'is_active'         => true, // Ministry Admins are active by default
        ]);

        // Assign the role and attach the ministry
        $user->assignRole('ministry_admin');
        $user->ministries()->attach($data['ministry_id']);

        return redirect()->route('edc.ministry-admins.index')
                         ->with('success', 'Ministry Admin created successfully.');
    }
}

