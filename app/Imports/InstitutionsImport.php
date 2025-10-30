<?php

namespace App\Imports;

use App\Models\Router;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;

// Using ToModel for robust, row-by-row validation and creation.
// SkipsOnFailure has been intentionally removed to force errors to be reported.
class InstitutionsImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Find the creator and manager. firstOrFail() will automatically stop the import
        // if a user is not found, which is safer than creating orphaned data.
        $creator = User::where('username', $row['creator_username'])->firstOrFail();
        $manager = User::where('username', $row['manager_username'])->firstOrFail();

        return new Router([
            'ministry_id'       => $row['ministry_id'],
            'creator_id'        => $creator->id,
            'manager_id'        => $manager->id,
            'institution_name'  => $row['institution_name'],
            'internet_id'       => $row['internet_id'],
            'mac_address'       => $row['mac_address'],
            'activation_date'   => $row['activation_date'], // This will now be correctly formatted
            'connection_code'   => $row['connection_code'] ?? null,
            'head_name'         => $row['head_name'] ?? null,
            'head_mobile'       => $row['head_mobile'] ?? null,
            'division'          => $row['division'] ?? null,
            'district'          => $row['district'] ?? null,
            'upazila'           => $row['upazila'] ?? null,
            'union'             => $row['union'] ?? null,
            'village'           => $row['village'] ?? null,
            'address_direction' => $row['address_direction'] ?? null,
            'latitude'          => $row['latitude'] ?? null,
            'longitude'         => $row['longitude'] ?? null,
            'edc_book_sl_no'    => $row['edc_book_sl_no'] ?? null, // Added based on your other code
        'pop_code'          => $row['pop_code'] ?? null,       // Added based on your other code
        'has_electricity'   => isset($row['has_electricity']) ? filter_var($row['has_electricity'], FILTER_VALIDATE_BOOLEAN) : true, // Added based on your other code
        'emis_code'         => $row['emis_code'] ?? null,      // Added based on your other code
        'comments'          => $row['comments'] ?? null,       // Added based on your other code
        // --- ADD THIS LINE ---
        'is_active'         => true,
        ]);
    }

    /**
     * Define validation rules for each row.
     */
    public function rules(): array
    {
        return [
            // Using '*.attribute' ensures row numbers are included in error messages.
            '*.ministry_id' => ['required', 'integer', 'exists:ministries,id'],
            '*.institution_name' => ['required', 'string', 'max:255'],
            '*.internet_id' => ['required', 'string', 'max:255', 'unique:routers,internet_id'],
            '*.mac_address' => ['required', 'string', 'unique:routers,mac_address'],
            '*.activation_date' => ['required', 'date_format:Y-m-d H:i:s'], // Explicitly define the required format
            '*.creator_username' => ['required', 'string', 'exists:users,username'],
            '*.manager_username' => ['required', 'string', 'exists:users,username'],
            '*.head_mobile' => ['nullable', 'string'], // Ensure mobile is treated as a string
        ];
    }
}

