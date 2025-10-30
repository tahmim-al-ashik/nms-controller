<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ministry;
use App\Models\Isp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class AdminUserController extends Controller
{
//    public function __construct()
//     {
//         $this->middleware(['auth', 'role:super_admin|admin']);
//         $this->middleware('permission:user.activate')->only('toggleActivation');
//         $this->middleware('permission:user.update.any')->only(['edit', 'update', 'editPermissions', 'updatePermissions', 'resetPassword']);
//     }

    /**
     * List users, with filtering by role and search functionality.
     */
 public function __construct()
    {
        $this->middleware(['auth', 'activated']);

        // Define permissions for each action
        $this->middleware('permission:user.view.any')->only('index');
        $this->middleware('permission:user.view')->only('show');
        $this->middleware('permission:user.create')->only(['create', 'store']);
        $this->middleware('permission:user.update')->only(['edit', 'update']);
        $this->middleware('permission:user.delete')->only('destroy');
        $this->middleware('permission:user.activate')->only('toggleActivation');
        $this->middleware('permission:user.update.permissions')->only(['editPermissions', 'updatePermissions']);
         $this->middleware('permission:user.bulk.add')->only(['showBulkAddForm', 'handleBulkAdd', 'downloadUserTemplate']); // <-- PROTECT NEW METHODS
    }

    /**
     * List all users with filtering and search.
     */
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'string', 'in:active,inactive'],
            'q' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
        ]);

        $query = User::with('roles', 'isp');
        $currentUser = auth()->user();

        // Scope queries for non-super admins
        if (!$currentUser->hasRole('super_admin')) {
            $query->whereDoesntHave('roles', fn($r) => $r->where('name', 'super_admin'));
        }
        if ($currentUser->hasRole('project_admin')) {
            $query->where(function ($q) use ($currentUser) {
                $q->where('created_by_user_id', $currentUser->id) // Users they created
                ->orWhere('id', $currentUser->id);              // Themselves
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('is_active', $request->input('status') === 'active');
        }

        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            $query->where(fn($subQuery) => $subQuery
                ->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('username', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%"));
        }

        $perPage = $request->input('per_page', 20);
        $users = $query->latest()->paginate($perPage)->withQueryString();

        return view('edcpanel.admins.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = [
            'admin',
            'project_admin',
            'project_manager',
            'project_supervisor',
            'ministry_admin',
            'ministry_manager',
            'supervisor',
        ];

        $ministries = Ministry::orderBy('name')->get();
        $isps = Isp::orderBy('name')->get();

        return view('edcpanel.admins.create', compact('roles', 'ministries', 'isps'));
    }

    // public function create()
    // {
    //     $roles = Role::where('name', '!=', 'super_admin')->pluck('name');
    //     $ministries = Ministry::orderBy('name')->get();
    //     $isps = Isp::orderBy('name')->get();

    //     return view('edcpanel.admins.create', compact('roles', 'ministries', 'isps'));
    // }


    /**
     * Store a new user in the database.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:191'],
            'username'     => ['required', 'string', 'max:191', 'unique:users,username'],
            'email'        => ['required', 'email', 'max:191', 'unique:users,email'],
            'password'     => ['required', 'string', 'min:8'],
            'role'         => ['required', 'string', Rule::in([
                'admin','project_admin','project_manager','project_supervisor',
                'ministry_admin','ministry_manager','supervisor'
            ])],
            'ministries'   => ['array'],
            'ministries.*' => ['integer', 'exists:ministries,id'],
            'isp_id'       => ['nullable', 'required_if:role,project_admin', 'integer', 'exists:isps,id'],
            'mobile_number'     => ['required', 'string', 'max:20'],
            'whatsapp_number'   => ['required', 'string', 'max:20'],
            'division'          => ['nullable', 'string', 'max:191'],
            'district'          => ['nullable', 'string', 'max:191'],
            'upazila'           => ['nullable', 'string', 'max:191'],
            'union'             => ['nullable', 'string', 'max:191'],
            'village'           => ['nullable', 'string', 'max:191'],
            'address_direction' => ['nullable', 'string', 'max:255'],
            'latitude'          => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'         => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        // Note: The username is now taken directly from the form, but here is fallback logic
        // if you decide to remove it from the form again.
        $username = $data['username'];
        if (User::where('username', $username)->exists()) {
            return back()->withErrors(['username' => 'This username is already taken.'])->withInput();
        }

        $user = User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'username'          => $username,
            'password'          => Hash::make($data['password']),
            'password_plain'    => $data['password'],
            'is_active'         => false,
            'isp_id'            => $data['isp_id'] ?? null,
            'mobile_number'     => $data['mobile_number'],
            'whatsapp_number'   => $data['whatsapp_number'],
            'division'          => $data['division'] ?? null,
            'district'          => $data['district'] ?? null,
            'upazila'           => $data['upazila'] ?? null,
            'union'             => $data['union'] ?? null,
            'village'           => $data['village'] ?? null,
            'address_direction' => $data['address_direction'] ?? null,
            'latitude'          => $data['latitude'] ?? null,
            'longitude'         => $data['longitude'] ?? null, // BUG FIX: Was using $data['latitude']
        ]);

        $user->syncRoles([$data['role']]);

        if (!empty($data['ministries'])) {
            $user->ministries()->sync($data['ministries']);
        }

        return redirect()
            ->route('edc.admins.index')
            ->with('success', 'User created (inactive). Waiting for Super Admin activation.');
    }

    /**
     * Display the specified user's details.
     */
   public function show(string $id) // MODIFIED: Find user by ID
    {
        $user = User::findOrFail($id); // Find the user manually.
        return view('edcpanel.admins.show', compact('user'));
    }
    /**
     * Show the form for editing the specified user.
     */
public function edit(string $id) // MODIFIED: Find user by ID
{
    $user = User::findOrFail($id); // Find the single user manually.

    $roles = [
        'admin','project_admin','project_manager','project_supervisor',
        'ministry_admin','ministry_manager','supervisor'
    ];
    $ministries = Ministry::orderBy('name')->get();
    $isps = Isp::orderBy('name')->get();

    return view('edcpanel.admins.edit', compact('user', 'roles', 'ministries', 'isps'));
}



    // public function edit(User $id)
    // {
    //       $user = User::findOrFail($id);
    //     $roles = [
    //         'admin','project_admin','project_manager','project_supervisor',
    //         'ministry_admin','ministry_manager','supervisor'
    //     ];
    //     $ministries = Ministry::orderBy('name')->get();
    //     $isps = Isp::orderBy('name')->get();

    //     return view('edcpanel.admins.edit', compact('user', 'roles', 'ministries', 'isps'));
    // }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, string $id)
    {
         $user = User::findOrFail($id);
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:191'],
            'email'    => ['required', 'email', 'max:191', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role'     => ['required', 'string'],
            'mobile_number'     => ['required', 'string', 'max:20'],
            'whatsapp_number'   => ['required', 'string', 'max:20'],
            'division'          => ['nullable', 'string', 'max:191'],
            'district'          => ['nullable', 'string', 'max:191'],
            'upazila'           => ['nullable', 'string', 'max:191'],
            'union'             => ['nullable', 'string', 'max:191'],
            'village'           => ['nullable', 'string', 'max:191'],
            'address_direction' => ['nullable', 'string', 'max:255'],
            'latitude'          => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'         => ['nullable', 'numeric', 'between:-180,180'],
            // Note: username is not included here as it's read-only in the edit form
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
            $data['password_plain'] = $request->input('password');
        } else {
            unset($data['password']);
        }

        $user->update($data);
        $user->syncRoles([$request->input('role')]);

        // Check if ministries array exists in the request before syncing
        if ($request->has('ministries')) {
            $user->ministries()->sync($request->input('ministries', []));
        }

        return redirect()->route('edc.admins.show', $user)->with('success', 'Admin details updated successfully.');
    }

    /**
     * Toggle the activation status of a user.
     */
    public function toggleActivation(string $id) // MODIFIED: Find user by ID
    {
        $user = User::findOrFail($id);
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot change your own activation state.');
        }
        if ($user->hasRole('super_admin')) {
            return back()->with('error', 'Super Admin activation state cannot be changed.');
        }
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', $user->is_active ? 'User activated.' : 'User suspended.');
    }

    /**
     * Show the permissions editor for a user.
     */
       public function editPermissions(string $id)
    {
        $user = User::findOrFail($id);
        $allPermissions  = Permission::orderBy('name')->get();

        // --- THIS IS THE FIX ---
        // Get ALL permissions the user has, whether direct or from a role.
        $userPermissions = $user->getAllPermissions()->pluck('name')->toArray();

        // Group permissions by the first part of their name (e.g., 'user', 'project')
        $groupedPermissions = $allPermissions->groupBy(function ($permission) {
            return ucfirst(explode('.', $permission->name)[0]);
        });

        return view('edcpanel.admins.permissions', compact('user', 'groupedPermissions', 'userPermissions'));
    }
    /**
     * Update the permissions for a specific user.
     */
    public function updatePermissions(Request $request, string $id) // MODIFIED: Find user by ID
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'permissions'   => ['array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $user->syncPermissions($data['permissions'] ?? []);

        return redirect()->route('edc.admins.index')->with('success', 'Permissions updated.');
    }

     public function destroy(string $id) // MODIFIED: Find user by ID
    {
        $user = User::findOrFail($id); // Find the user manually.
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Safety Check 2: Prevent anyone from deleting a Super Admin
        if ($user->hasRole('super_admin')) {
            return back()->with('error', 'Super Admin accounts cannot be deleted.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('edc.admins.index')->with('success', "User '{$userName}' has been permanently deleted.");
    }

    /**
     * Reset a user's password.
     */
   public function resetPassword(Request $request, string $id) // MODIFIED: Find user by ID
    {
        $user = User::findOrFail($id); // Find the user manually.
        $data = $request->validate([
            'new_password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($user->hasRole('super_admin')) {
            return back()->with('error', 'Cannot reset Super Admin password here.');
        }

        $plain = $data['new_password'] ?? Str::password(12);

        $user->password       = Hash::make($plain);
        $user->password_plain = $plain;
        $user->save();

        return back()->with('success', 'Password reset successfully.');
    }


     public function showBulkAddForm()
    {
        return view('edcpanel.admins.bulk-add');
    }

    /**
     * Handle the uploaded file for bulk user import.
     */
    public function handleBulkAdd(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,xlsx']);
    
        try {
            Excel::import(new UsersImport, $request->file('file'));
    
            return redirect()->route('edc.admins.index')
                ->with('success', 'Users imported successfully!');
    
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $errorHtml = '<strong>Import failed due to validation errors:</strong><ul>';
            foreach ($failures as $failure) {
                $errorHtml .= "<li>Row {$failure->row()}: {$failure->errors()[0]} on attribute '{$failure->attribute()}'</li>";
            }
            $errorHtml .= '</ul>';
    
            return back()->with('error', $errorHtml);
        } catch (\Exception $e) {
            return back()->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
    
    /**
     * Provide a downloadable template for the bulk user import.
     */
    public function downloadUserTemplate()
    {
        $path = storage_path('app/templates/user_import_template.xlsx');
    
        if (!file_exists($path)) {
            abort(404, 'Template file not found.');
        }
    
        return response()->download($path);
    }


}
