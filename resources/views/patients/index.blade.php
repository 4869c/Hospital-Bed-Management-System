<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Patients</title></head><body>
<h1>Patients</h1><ul>@foreach ($patients as $patient)<li><a href="{{ route('patients.show', $patient->id) }}">{{ $patient->nom }}</a>: {{ $patient->adresse }}</li>@endforeach</ul>
</body></html>
