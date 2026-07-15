<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lit extends Model
{
    public $timestamps = false;

    protected $fillable = ['status', 'id_service'];

    protected $table = 'lits';

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_lit');
    }

    public function sejours()
    {
        return $this->hasMany(Sejour::class, 'id_lit');
    }
}
