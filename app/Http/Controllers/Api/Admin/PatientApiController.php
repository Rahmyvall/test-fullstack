<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientApiController extends Controller
{
    // ----------------------------------------
    // GET /api/patients  -> list data
    // ----------------------------------------
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_record_no', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('created_at', 'desc')->paginate(10)
        ]);
    }

    // ----------------------------------------
    // POST /api/patients -> create
    // ----------------------------------------
    public function store(Request $request)
    {
        $request->validate([
            'medical_record_no' => 'required|unique:patients,medical_record_no',
            'name'              => 'required|string|max:100',
            'nik'               => 'nullable|string|max:50',
            'email'             => 'nullable|email',
            'phone'             => 'nullable|string|max:20',
        ]);

        $patient = Patient::create([
            'medical_record_no' => $request->medical_record_no,
            'name'              => $request->name,
            'nik'               => $request->nik,   // otomatis dienkripsi via mutators
            'email'             => $request->email, // otomatis dienkripsi
            'phone'             => $request->phone,
            'visit_count'       => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Patient created successfully.',
            'data' => $patient
        ], 201);
    }

    // ----------------------------------------
    // GET /api/patients/{id} -> detail
    // ----------------------------------------
    public function show(Patient $patient)
    {
        return response()->json([
            'success' => true,
            'data' => $patient
        ]);
    }

    // ----------------------------------------
    // PUT/PATCH /api/patients/{id} -> update
    // ----------------------------------------
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'medical_record_no' => 'required|unique:patients,medical_record_no,' . $patient->id,
            'name'              => 'required|string|max:100',
            'nik'               => 'nullable|string|max:50',
            'email'             => 'nullable|email',
            'phone'             => 'nullable|string|max:20',
            'visit_count'       => 'nullable|integer|min:0',
        ]);

        $patient->update([
            'medical_record_no' => $request->medical_record_no,
            'name'              => $request->name,
            'nik'               => $request->nik,   // otomatis dienkripsi
            'email'             => $request->email, // otomatis dienkripsi
            'phone'             => $request->phone,
            'visit_count'       => $request->visit_count ?? $patient->visit_count,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Patient updated successfully.',
            'data' => $patient
        ]);
    }

    // ----------------------------------------
    // DELETE /api/patients/{id}
    // ----------------------------------------
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully.'
        ]);
    }
}