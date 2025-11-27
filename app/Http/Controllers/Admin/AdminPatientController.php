<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class AdminPatientController extends Controller
{
    // -------------------------------
    // INDEX: Daftar pasien
    // -------------------------------
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_record_no', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderBy('id', 'desc')
                          ->paginate(10)
                          ->withQueryString();

        return view('dashboard.admin.patient.index', [
            'title' => 'Data Pasien',
            'patients' => $patients,
        ]);
    }

    // -------------------------------
    // CREATE: Form tambah pasien
    // -------------------------------
    public function create()
    {
        return view('dashboard.admin.patient.create', [
            'title' => 'Add New Patient'
        ]);
    }

    // -------------------------------
    // STORE: Simpan pasien baru
    // -------------------------------
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'nik'   => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'visit_count' => 'nullable|integer|min:0', // optional jika mau set awal
        ]);

        // Generate medical_record_no otomatis RM0001, RM0002, dst
        $lastPatient = Patient::orderBy('id', 'desc')->first();
        $nextId = $lastPatient ? $lastPatient->id + 1 : 1;
        $medical_record_no = 'RM' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        Patient::create([
            'medical_record_no' => $medical_record_no,
            'name' => $request->name,
            'nik'  => $request->nik,
            'email'=> $request->email,
            'phone'=> $request->phone,
            'visit_count' => $request->visit_count ?? 0, // bisa isi nilai awal selain 0
        ]);

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient created successfully.');
    }

    // -------------------------------
    // SHOW: Detail pasien
    // -------------------------------
    public function show(Patient $patient)
    {
        return view('dashboard.admin.patient.show', [
            'title' => 'Detail Patient',
            'patient' => $patient
        ]);
    }

    // -------------------------------
    // EDIT: Form edit pasien
    // -------------------------------
    public function edit(Patient $patient)
    {
        return view('dashboard.admin.patient.edit', [
            'title' => 'Edit Patient',
            'patient' => $patient
        ]);
    }

    // -------------------------------
    // UPDATE: Simpan perubahan pasien
    // -------------------------------
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'nik'   => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'visit_count' => 'nullable|integer|min:0', // optional update visit_count
        ]);

        $patient->update([
            'name'  => $request->name,
            'nik'   => $request->nik,
            'email' => $request->email,
            'phone' => $request->phone,
            'visit_count' => $request->visit_count ?? $patient->visit_count,
        ]);

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient updated successfully.');
    }

    // -------------------------------
    // DESTROY: Hapus pasien
    // -------------------------------
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient deleted successfully.');
    }

    // -------------------------------
    // Increment visit count
    // -------------------------------
    public function incrementVisit(Patient $patient)
    {
        $patient->increment('visit_count'); // menambah 1 setiap check-in
        return redirect()->back()->with('success', 'Visit count updated.');
    }
}