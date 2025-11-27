<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Models\Patient;
use Illuminate\Http\Request;

class AdminVisitController extends Controller
{
    /**
     * Tampilkan semua kunjungan dengan pagination
     */
    public function index(Request $request)
    {
        $title = 'Visit List';

        // Filter search jika ada
        $query = Visit::with('patient');

        if ($search = $request->get('search')) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_record_no', 'like', "%{$search}%");
            })
            ->orWhere('note', 'like', "%{$search}%");
        }

        $visits = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('dashboard.admin.visits.index', compact('visits', 'title'));
    }

    /**
     * Tampilkan form untuk membuat kunjungan baru
     */
    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $title = 'Create Visit';

        return view('dashboard.admin.visits.create', compact('patients', 'title'));
    }

    /**
     * Simpan kunjungan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'note' => 'nullable|string|max:1000',
        ]);

        Visit::create($validated);

        return redirect()->route('admin.visits.index')
                         ->with('success', 'Visit created successfully');
    }

    /**
     * Tampilkan form edit kunjungan
     */
    public function edit($id)
    {
        $visit = Visit::findOrFail($id);
        $patients = Patient::orderBy('name')->get();
        $title = 'Edit Visit';

        return view('dashboard.admin.visits.edit', compact('visit', 'patients', 'title'));
    }

    /**
     * Update kunjungan
     */
    public function update(Request $request, $id)
    {
        $visit = Visit::findOrFail($id);

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'note' => 'nullable|string|max:1000',
        ]);

        $visit->update($validated);

        return redirect()->route('admin.visits.index')
                         ->with('success', 'Visit updated successfully');
    }

    /**
     * Hapus kunjungan
     */
    public function destroy($id)
    {
        $visit = Visit::findOrFail($id);
        $visit->delete();

        return redirect()->route('admin.visits.index')
                         ->with('success', 'Visit deleted successfully');
    }
}