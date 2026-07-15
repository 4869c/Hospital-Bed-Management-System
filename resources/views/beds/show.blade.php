<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Bed Details</title></head><body>
<h1>Bed Details</h1><p>Bed: {{ $bed->id }}</p><p>Status: {{ $bed->status }}</p><p>Service: {{ $bed->service->nom }}</p><h2>Stays</h2><ul>@foreach ($bed->sejours as $stay)<li>{{ $stay->patient->nom }}: {{ $stay->date_admission->toDateString() }} to {{ $stay->date_de_sortie->toDateString() }}</li>@endforeach</ul>
</body></html>
