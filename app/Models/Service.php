<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public $timestamps = false;

    protected $fillable = ['nom'];
    protected $table = 'services';
    public function lits()
    {
        return $this->hasMany(Lit::class, 'id_Service');
    }
}
