<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Stays</title></head><body>
<h1>Stays</h1><ul>@foreach ($stays as $stay)<li><a href="{{ route('stays.show', $stay->id) }}">Stay {{ $stay->id }}</a>: {{ $stay->patient->nom }} — {{ $stay->date_admission->toDateString() }}</li>@endforeach</ul>
</body></html>
