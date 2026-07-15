<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Appointment Details</title></head><body>
<h1>Appointment Details</h1><p>Patient: {{ $appointment->patient->nom }}</p><p>Bed: {{ $appointment->lit->id }}</p><p>Status: {{ $appointment->statut }}</p><p>Expected discharge: {{ $appointment->date_sortie_prevue->toDateString() }}</p>
</body></html>
