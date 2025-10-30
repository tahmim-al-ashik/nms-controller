<?php

namespace App\Http\Controllers;

use App\Imports\InstitutionsImport;
use App\Imports\IspsImport;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class BulkImportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'activated']);
        $this->middleware('permission:system.bulk_import');
    }

    /**
     * Display the main bulk import page.
     */
    public function index()
    {
        return view('edcpanel.bulk-import.index');
    }

    /**
     * Handle the ISP file upload with proper validation error handling.
     */
    public function importIsps(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,xlsx']);

        try {
            Excel::import(new IspsImport, $request->file('file'));
            return back()->with('success_isp', 'ISPs imported successfully!');
        
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $errorHtml = '<strong>ISP Import Failed:</strong><ul>';
            foreach ($failures as $failure) {
                // This will now correctly report which row failed and why
                $errorHtml .= "<li>Row {$failure->row()}: {$failure->errors()[0]} on attribute '{$failure->attribute()}'</li>";
            }
            $errorHtml .= '</ul>';
            return back()->with('error_isp', $errorHtml);

        } catch (\Exception $e) {
            return back()->with('error_isp', 'An unexpected error occurred during ISP Import: ' . $e->getMessage());
        }
    }

    /**
     * Handle the Users file upload.
     */
    public function importUsers(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,xlsx']);
        try {
            Excel::import(new UsersImport, $request->file('file'));
            return back()->with('success_user', 'Users imported successfully!');
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $errorHtml = '<strong>User import failed due to validation errors:</strong><ul>';
            foreach ($failures as $failure) {
                $errorHtml .= "<li>Row {$failure->row()}: {$failure->errors()[0]} on attribute '{$failure->attribute()}'</li>";
            }
            $errorHtml .= '</ul>';
            return back()->with('error_user', $errorHtml);
        } catch (\Exception $e) {
            return back()->with('error_user', 'An unexpected error occurred during user import: ' . $e->getMessage());
        }
    }

    /**
     * Handle the Institutions file upload.
     */
    public function importInstitutions(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,xlsx']);
        try {
            Excel::import(new InstitutionsImport, $request->file('file'));
            return back()->with('success_institution', 'Institutions imported successfully!');
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $errorHtml = '<strong>Institution import failed due to validation errors:</strong><ul>';
            foreach ($failures as $failure) {
                $errorHtml .= "<li>Row {$failure->row()}: {$failure->errors()[0]} (Value: '" . ($failure->values()[$failure->attribute()] ?? '') . "')</li>";
            }
            $errorHtml .= '</ul>';
            return back()->with('error_institution', $errorHtml);
        } catch (\Exception $e) {
            return back()->with('error_institution', 'An unexpected error occurred during institution import: ' . $e->getMessage());
        }
    }
    
    /**
     * Provide a downloadable template for ISPs.
     */
    public function downloadIspTemplate()
    {
        $path = storage_path('app/templates/01_isp_import_template.xlsx');
        if (!file_exists($path)) abort(404);
        return response()->download($path);
    }

    /**
     * Provide a downloadable template for Users.
     */
    public function downloadUserTemplate()
    {
        $path = storage_path('app/templates/02_user_import_template.xlsx');
        if (!file_exists($path)) abort(404);
        return response()->download($path);
    }
    
    /**
     * Provide a downloadable template for Institutions.
     */
    public function downloadInstitutionTemplate()
    {
        $path = storage_path('app/templates/03_institution_import_template.xlsx');
        if (!file_exists($path)) abort(404);
        return response()->download($path);
    }
}