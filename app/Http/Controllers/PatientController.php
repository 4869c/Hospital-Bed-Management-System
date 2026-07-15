<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(): View
    {
        return view('patients.index', ['patients' => Patient::query()->get()]);
    }

    public function show(int $id): View
    {
        return view('patients.show', ['patient' => Patient::query()->with(['reservations.lit', 'sejours.lit'])->findOrFail($id)]);
    }
}
