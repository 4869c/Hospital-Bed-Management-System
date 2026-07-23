<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(): View
    {
        $search = request('search');
        $patients = Patient::query()
            ->when($search, fn($q) => $q->where('nom', 'like', "%{$search}%"))
            ->orderBy('id', 'desc')
            ->get();
            
        return view('patients.index', ['patients' => $patients]);
    }

    public function create(): View
    {
        return view('patients.form', ['patient' => new Patient]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => 'required|string|max:50',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:100',
        ]);

        $patient = Patient::query()->create($data);

        return redirect()->route('patients.show', $patient->id)
            ->with('success', 'Patient created successfully.');
    }

    public function show(int $id): View
    {
        return view('patients.show', ['patient' => Patient::query()->with(['reservations.lit', 'sejours.lit'])->findOrFail($id)]);
    }

    public function edit(int $id): View
    {
        return view('patients.form', ['patient' => Patient::query()->findOrFail($id)]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'nom' => 'required|string|max:50',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:100',
        ]);

        Patient::query()->where('id', $id)->update($data);

        return redirect()->route('patients.show', $id)
            ->with('success', 'Patient updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Patient::query()->where('id', $id)->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient deleted successfully.');
    }
}
