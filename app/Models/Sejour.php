<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sejour extends Model
{
    public $timestamps = false;

    protected $table = 'sejours';

    protected $fillable = [
        'date_admission',
        'date_de_sortie',
        'id_patient',
        'id_lit',
    ];

    protected $casts = [
        'date_admission' => 'date',
        'date_de_sortie' => 'date',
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
