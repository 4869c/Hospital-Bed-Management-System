<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    public $timestamps = false;

    protected $table = 'patients';

    protected $fillable = ['nom', 'adresse'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_patient');
    }

    public function sejours()
    {
        return $this->hasMany(Sejour::class, 'id_patient');
    }
}
