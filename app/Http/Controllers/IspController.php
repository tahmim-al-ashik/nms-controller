<?php

namespace App\Http\Controllers;

use App\Models\Isp; // Assuming your ISP model is App\Models\Isp
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IspController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('isps')], // 'isps' is your table name
        ]);

        try {
            $isp = Isp::create($validatedData);
            return response()->json([
                'success' => true,
                'message' => 'ISP created successfully.',
                'isp' => $isp
            ], 201); // 201 Created
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create ISP.',
                'errors' => ['name' => [$e->getMessage()]] // Generic error for now
            ], 500); // 500 Internal Server Error
        }
    }

    // You might also need an index method to fetch all ISPs for the dropdown
    public function index()
    {
        $isps = Isp::orderBy('name')->get();
        return response()->json(['isps' => $isps]);
    }

    // Add other ISP management methods here (edit, delete, etc.)
}