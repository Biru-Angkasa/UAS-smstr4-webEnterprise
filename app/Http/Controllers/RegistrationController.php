<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['patient', 'polyclinic'])->latest()->paginate(10);
        return view('registrations.index', compact('registrations'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $polyclinics = Polyclinic::orderBy('name')->get();
        return view('registrations.create', compact('patients', 'polyclinics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'polyclinic_id' => 'required|exists:polyclinics,id',
            'date' => 'required|date',
            'complaint' => 'required|string|max:255',
            'diagnosis' => 'nullable|string|max:255',
            'action' => 'nullable|string|max:255',
        ]);

        Registration::create($validated);

        return redirect()->route('registrations.index')->with('success', 'Data pendaftaran berhasil ditambahkan.');
    }

    public function show(Registration $registration)
    {
        $registration->load(['patient', 'polyclinic']);
        return view('registrations.show', compact('registration'));
    }

    public function edit(Registration $registration)
    {
        $patients = Patient::orderBy('name')->get();
        $polyclinics = Polyclinic::orderBy('name')->get();
        return view('registrations.edit', compact('registration', 'patients', 'polyclinics'));
    }

    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'polyclinic_id' => 'required|exists:polyclinics,id',
            'date' => 'required|date',
            'complaint' => 'required|string|max:255',
            'diagnosis' => 'nullable|string|max:255',
            'action' => 'nullable|string|max:255',
        ]);

        $registration->update($validated);

        return redirect()->route('registrations.index')->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()->route('registrations.index')->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
