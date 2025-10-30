<?php

namespace App\Imports;

use App\Models\Isp;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Validators\ValidationException;

class UsersImport implements ToCollection, WithHeadingRow
{
    use Importable;

    public function collection(Collection $rows)
    {
        // 1. Initial validation for required fields and unique constraints against the database.
        // CRITICAL FIX: The 'exists:users,username' rule for creator_username is REMOVED here.
        // We will validate its existence manually after creating the parent users.
        $validator = Validator::make($rows->toArray(), [
            '*.name' => ['required', 'string', 'max:191'],
            '*.username' => ['required', 'string', 'max:191', 'unique:users,username'],
            '*.email' => ['required', 'email', 'max:191', 'unique:users,email'],
            '*.password' => ['required', 'string', 'min:8'],
            '*.role' => ['required', 'string', 'in:admin,project_admin,project_manager,project_supervisor,ministry_admin,ministry_manager,supervisor'],
            '*.isp_name' => ['nullable', 'required_if:*.role,project_admin', 'string', 'exists:isps,name'],
            '*.ministry_id' => ['nullable', 'required_if:*.role,ministry_admin', 'integer', 'exists:ministries,id'],
            '*.creator_username' => ['nullable', 'required_if:*.role,project_manager,project_supervisor,ministry_manager', 'string'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator->errors(), []);
        }

        // 2. Process users in order of hierarchy
        $userMap = []; // To store [username => newly_created_user_id]
        $validationFailures = [];
        $rolesInOrder = ['admin', 'project_admin', 'ministry_admin', 'supervisor'];
        $dependentRoles = ['project_manager', 'project_supervisor', 'ministry_manager'];

        // 3. Create "Creator" users first
        foreach ($rows->whereIn('role', $rolesInOrder) as $index => $row) {
            $user = $this->createUser($row->toArray());
            $userMap[$user->username] = $user->id;
        }

        // 4. Create "Dependent" users and link them to their creators
        foreach ($rows->whereIn('role', $dependentRoles) as $index => $row) {
            $creatorUsername = $row['creator_username'];

            // Manually validate that the creator exists, either from this batch or the database.
            $creatorId = $userMap[$creatorUsername] ?? User::where('username', $creatorUsername)->value('id');

            if ($creatorId) {
                $user = $this->createUser($row->toArray(), $creatorId);
                $userMap[$user->username] = $user->id;
            } else {
                // If creator is not found, add a validation failure message.
                $validationFailures[] = "Row " . ($index + 2) . ": The creator_username '{$creatorUsername}' is invalid or does not exist.";
                continue;
            }
        }

        // 5. If any manual validation failures occurred, throw a single exception.
        if (!empty($validationFailures)) {
            // This creates an HTML list of errors that the controller will display.
            $errorHtml = '<ul><li>' . implode('</li><li>', $validationFailures) . '</li></ul>';
            throw new \Exception($errorHtml);
        }
    }

    /**
     * Helper function to create a user from a row.
     */
    private function createUser(array $row, ?int $creatorId = null): User
    {
        $data = [
            'name' => $row['name'],
            'username' => $row['username'],
            'email' => $row['email'],
            'password' => Hash::make($row['password']),
            'password_plain' => $row['password'],
            'is_active' => true,
            'mobile_number' => $row['mobile_number'] ?? null,
            'whatsapp_number' => $row['whatsapp_number'] ?? null,
            'division' => $row['division'] ?? null,
            'district' => $row['district'] ?? null,
            'upazila' => $row['upazila'] ?? null,
            'created_by_user_id' => $creatorId,
        ];

        if ($row['role'] === 'project_admin' && !empty($row['isp_name'])) {
            $data['isp_id'] = Isp::where('name', $row['isp_name'])->value('id');
        }

        $user = User::create($data);
        $user->assignRole($row['role']);

        if ($row['role'] === 'ministry_admin' && !empty($row['ministry_id'])) {
            $user->ministries()->sync([$row['ministry_id']]);
        }
        
        return $user;
    }
}