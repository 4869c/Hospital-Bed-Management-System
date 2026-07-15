<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Patient Details</title></head><body>
<h1>Patient Details</h1><p>Name: {{ $patient->nom }}</p><p>Address: {{ $patient->adresse }}</p><h2>Stays</h2><ul>@foreach ($patient->sejours as $stay)<li>Bed {{ $stay->lit->id }}: {{ $stay->date_admission->toDateString() }}</li>@endforeach</ul>
</body></html>
