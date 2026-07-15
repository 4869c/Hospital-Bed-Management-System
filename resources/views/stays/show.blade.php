<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Stay Details</title></head><body>
<h1>Stay Details</h1><p>Patient: {{ $stay->patient->nom }}</p><p>Service: {{ $stay->lit->service->nom }}</p><p>Admission: {{ $stay->date_admission->toDateString() }}</p><p>Discharge: {{ $stay->date_de_sortie->toDateString() }}</p>
</body></html>
