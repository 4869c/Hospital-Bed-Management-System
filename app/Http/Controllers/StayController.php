<?php

namespace App\Http\Controllers;

use App\Models\Lit;
use App\Models\Patient;
use App\Models\Sejour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StayController extends Controller
{
    public function index(): View
    {
        return view('stays.index', ['stays' => Sejour::query()->with(['patient', 'lit.service'])->get()]);
    }

    public function create(): View
    {
        return view('stays.form', [
            'stay' => new Sejour,
            'patients' => Patient::all(),
            'beds' => Lit::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'date_admission' => 'required|date',
            'date_de_sortie' => 'required|date|after_or_equal:date_admission',
            'id_patient' => 'required|exists:patients,id',
            'id_lit' => 'required|exists:lits,id',
        ]);

        Sejour::query()->create($data);

        return redirect()->route('stays.index')
            ->with('success', 'Stay created successfully.');
    }

    public function show(int $id): View
    {
        return view('stays.show', ['stay' => Sejour::query()->with(['patient', 'lit.service'])->findOrFail($id)]);
    }

    public function edit(int $id): View
    {
        return view('stays.form', [
            'stay' => Sejour::query()->findOrFail($id),
            'patients' => Patient::all(),
            'beds' => Lit::all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'date_admission' => 'required|date',
            'date_de_sortie' => 'required|date|after_or_equal:date_admission',
            'id_patient' => 'required|exists:patients,id',
            'id_lit' => 'required|exists:lits,id',
        ]);

        Sejour::query()->where('id', $id)->update($data);

        return redirect()->route('stays.show', $id)
            ->with('success', 'Stay updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Sejour::query()->where('id', $id)->delete();

        return redirect()->route('stays.index')
            ->with('success', 'Stay deleted successfully.');
    }
}
