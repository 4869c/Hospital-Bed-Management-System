<?php

namespace App\Http\Controllers;

use App\Models\Lit;
use Illuminate\View\View;

class BedController extends Controller
{
    public function index(): View
    {
        return view('beds.index', ['beds' => Lit::query()->with('service')->get()]);
    }

    public function show(int $id): View
    {
        return view('beds.show', ['bed' => Lit::query()->with(['service', 'reservations.patient', 'sejours.patient'])->findOrFail($id)]);
    }
}
