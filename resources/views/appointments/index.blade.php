<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Appointments</title></head><body>
<h1>Appointments</h1><ul>@foreach ($appointments as $appointment)<li><a href="{{ route('appointments.show', $appointment->id) }}">Appointment {{ $appointment->id }}</a>: {{ $appointment->patient->nom }} — {{ $appointment->statut }}</li>@endforeach</ul>
</body></html>
