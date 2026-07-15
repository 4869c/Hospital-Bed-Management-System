<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Beds</title></head><body>
<h1>Beds</h1><ul>@foreach ($beds as $bed)<li><a href="{{ route('beds.show', $bed->id) }}">Bed {{ $bed->id }}</a>: {{ $bed->status }} — {{ $bed->service->nom }}</li>@endforeach</ul>
</body></html>
