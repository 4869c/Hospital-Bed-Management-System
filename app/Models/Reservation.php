<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    public $timestamps = false;

    protected $table = 'reservations';

    protected $fillable = [
        'prevu',
        'date_admission_prevue',
        'date_sortie_prevue',
        'statut',
        'id_patient',
        'id_lit',
    ];

    protected $casts = [
        'prevu' => 'date',
        'date_admission_prevue' => 'date',
        'date_sortie_prevue' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'id_patient');
    }

    public function lit()
    {
        return $this->belongsTo(Lit::class, 'id_lit');
    }
}
