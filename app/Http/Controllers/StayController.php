<?php

namespace App\Http\Controllers;

use App\Models\Sejour;
use Illuminate\View\View;

class StayController extends Controller
{
    public function index(): View
    {
        return view('stays.index', ['stays' => Sejour::query()->with(['patient', 'lit.service'])->get()]);
    }

    public function show(int $id): View
    {
        return view('stays.show', ['stay' => Sejour::query()->with(['patient', 'lit.service'])->findOrFail($id)]);
    }
}
