<?php

namespace App\Http\Controllers;

use App\Models\Lit;
use App\Models\Patient;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        return view('reservations.index', [
            'reservations' => Reservation::query()->with(['patient', 'lit'])->latest('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('reservations.form', [
            'reservation' => new Reservation,
            'patients' => Patient::all(),
            'beds' => Lit::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'prevu' => 'nullable|date',
            'date_admission_prevue' => 'required|date',
            'date_sortie_prevue' => 'required|date|after_or_equal:date_admission_prevue',
            'statut' => 'required|string|in:upcoming,in_progress,completed,cancelled',
            'id_patient' => 'required|exists:patients,id',
            'id_lit' => 'required|exists:lits,id',
        ]);

        $data['prevu'] ??= $data['date_admission_prevue'];

        Reservation::query()->create($data);

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation created successfully.');
    }

    public function show(int $id): View
    {
        return view('reservations.show', [
            'reservation' => Reservation::query()->with(['patient', 'lit.service'])->findOrFail($id),
        ]);
    }

    public function edit(int $id): View
    {
        return view('reservations.form', [
            'reservation' => Reservation::query()->findOrFail($id),
            'patients' => Patient::all(),
            'beds' => Lit::all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'prevu' => 'nullable|date',
            'date_admission_prevue' => 'required|date',
            'date_sortie_prevue' => 'required|date|after_or_equal:date_admission_prevue',
            'statut' => 'required|string|in:upcoming,in_progress,completed,cancelled',
            'id_patient' => 'required|exists:patients,id',
            'id_lit' => 'required|exists:lits,id',
        ]);

        Reservation::query()->where('id', $id)->update($data);

        return redirect()->route('reservations.show', $id)
            ->with('success', 'Reservation updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Reservation::query()->where('id', $id)->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation cancelled successfully.');
    }
}
