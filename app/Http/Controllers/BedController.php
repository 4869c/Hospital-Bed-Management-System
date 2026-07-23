<?php

namespace App\Http\Controllers;

use App\Models\Lit;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BedController extends Controller
{
    public function index(): View
    {
        return view('beds.index', ['beds' => Lit::query()->with('service')->get()]);
    }

    public function create(): View
    {
        return view('beds.form', [
            'bed' => new Lit,
            'services' => Service::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|string|in:available,occupied,cleaning',
            'id_service' => 'required|exists:services,id',
        ]);

        Lit::query()->create($data);

        return redirect()->route('beds.index')
            ->with('success', 'Bed created successfully.');
    }

    public function show(int $id): View
    {
        return view('beds.show', ['bed' => Lit::query()->with(['service', 'reservations.patient', 'sejours.patient'])->findOrFail($id)]);
    }

    public function edit(int $id): View
    {
        return view('beds.form', [
            'bed' => Lit::query()->findOrFail($id),
            'services' => Service::all(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|string|in:available,occupied,cleaning',
            'id_service' => 'required|exists:services,id',
        ]);

        Lit::query()->where('id', $id)->update($data);

        return redirect()->route('beds.show', $id)
            ->with('success', 'Bed updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Lit::query()->where('id', $id)->delete();

        return redirect()->route('beds.index')
            ->with('success', 'Bed deleted successfully.');
    }
}
