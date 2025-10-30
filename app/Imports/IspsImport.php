<?php

namespace App\Imports;

use App\Models\Isp;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;

// NOTICE: SkipsOnFailure and SkipsFailures have been REMOVED.
// This is the critical change that will force errors to be reported.
class IspsImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Isp([
            'name' => $row['name'],
        ]);
    }

    /**
     * Define validation rules for each row.
     */
    public function rules(): array
    {
        return [
            // Using '*.name' helps provide the row number in the error message
            '*.name' => 'required|string|unique:isps,name',
        ];
    }
}