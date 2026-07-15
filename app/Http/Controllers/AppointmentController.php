<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(): View
    {
        return view('appointments.index', ['appointments' => Reservation::query()->with(['patient', 'lit'])->get()]);
    }

    public function show(int $id): View
    {
        return view('appointments.show', ['appointment' => Reservation::query()->with(['patient', 'lit.service'])->findOrFail($id)]);
    }
}
