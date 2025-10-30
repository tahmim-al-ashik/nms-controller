<?php

namespace App\Http\Controllers;

use App\Models\Isp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProjectAdminController extends Controller
{
    public function __construct()
    {
        // Only Super Admins and regular Admins can manage Project Admins
        $this->middleware(['auth', 'activated', 'role:super_admin|admin']);
    }

    /**
     * Display a listing of the Project Admins.
     */
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $baseQuery = User::role('project_admin')
                         ->with('isp')
                         ->withCount('ministries');

        // --- Calculate Summary Stats ---
        $totalAdmins = (clone $baseQuery)->count();
        $activeAdmins = (clone $baseQuery)->where('is_active', true)->count();
        $inactiveAdmins = $totalAdmins - $activeAdmins;

        // --- Apply Filters for Table View ---
        $query = $baseQuery->latest();

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            $query->where(function($subQuery) use ($searchTerm) {
                $subQuery->where('name', 'like', "%{$searchTerm}%")
                         ->orWhere('username', 'like', "%{$searchTerm}%")
                         ->orWhereHas('isp', fn($q) => $q->where('name', 'like', "%{$searchTerm}%"));
            });
        }
        
        $projectAdmins = $query->paginate(10)->withQueryString();

        return view('edcpanel.project-admins.index', compact(
            'projectAdmins', 'totalAdmins', 'activeAdmins', 'inactiveAdmins'
        ));
    }

    /**
     * Show the form for creating a new Project Admin.
     */
    public function create()
    {
        // Fetch data for the form's dropdowns
        $isps = Isp::orderBy('name')->get();
        $divisions = DB::table('divisions')->orderBy('name')->get();
        $districts = DB::table('districts')->orderBy('name')->get();
        $upazilas = DB::table('upazilas')->orderBy('name')->get();
        $unions = DB::table('unions')->orderBy('name')->get();

        // Return the correct view
        return view('edcpanel.project-admins.create', compact('isps', 'divisions', 'districts', 'upazilas', 'unions'));
    }

    /**
     * Store a newly created Project Admin in storage.
     */
   public function store(Request $request)
    {
        $data = $request->validate([
            'project_name'        => ['required', 'string', 'max:191'],
            'username'            => ['required', 'string', 'max:191', 'unique:users,username'],
            'mobile_number'       => ['required', 'string', 'max:20'],
            'whatsapp_number'     => ['required', 'string', 'max:20'],
            'email'               => ['required', 'email', 'max:191', 'unique:users,email'],
            'installation_cost'   => ['required', 'numeric', 'min:0'],
            'isp_id'              => ['required', 'integer', 'exists:isps,id'],
            'division'            => ['required', 'string', 'max:191'],
            'district'            => ['required', 'string', 'max:191'],
            'upazila'             => ['required', 'string', 'max:191'],
            'union'               => ['required', 'string', 'max:191'],
            'village'             => ['required', 'string', 'max:191'],
            'address_direction'   => ['required', 'string', 'max:255'],
            'latitude'            => ['required', 'numeric', 'between:-90,90'],
            'longitude'           => ['required', 'numeric', 'between:-180,180'],
            'proprietor_name'     => ['required', 'string', 'max:191'],
            'proprietor_mobile'   => ['required', 'string', 'max:20'],
            'proprietor_email'    => ['required', 'email', 'max:191'],
            'bank_name'           => ['required', 'string', 'max:191'],
            'bank_account_name'   => ['required', 'string', 'max:191'],
            'bank_account_number' => ['required', 'string', 'max:191'],
            'bank_branch_address' => ['required', 'string', 'max:255'],
        ]);
        
        // Automatically generate a secure password
        $password = Str::password(10);

        $user = User::create([
            'name'                  => $data['project_name'],
            'username'              => $data['username'],
            'mobile_number'         => $data['mobile_number'],
            'whatsapp_number'       => $data['whatsapp_number'],
            'email'                 => $data['email'],
            'password'              => Hash::make($password),
            'password_plain'        => $password,
            'installation_cost'     => $data['installation_cost'],
            'isp_id'                => $data['isp_id'],
            'division'              => $data['division'],
            'district'              => $data['district'],
            'upazila'               => $data['upazila'],
            'union'                 => $data['union'],
            'village'               => $data['village'],
            'address_direction'     => $data['address_direction'],
            'latitude'              => $data['latitude'],
            'longitude'             => $data['longitude'],
            'proprietor_name'       => $data['proprietor_name'],
            'proprietor_mobile'     => $data['proprietor_mobile'],
            'proprietor_email'      => $data['proprietor_email'],
            'bank_name'             => $data['bank_name'],
            'bank_account_name'     => $data['bank_account_name'],
            'bank_account_number'   => $data['bank_account_number'],
            'bank_branch_address'   => $data['bank_branch_address'],
            'is_active'             => true, // Project Admins are active by default
        ]);

        // Assign the correct, specific role
        $user->assignRole('project_admin');

        return redirect()->route('edc.project-admins.index')
                         ->with('success', "Project Admin '{$user->name}' created successfully. The generated password is: " . $password);
    }
}

