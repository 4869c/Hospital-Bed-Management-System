<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    public $timestamps = false;

    protected $fillable = ['nom'];

    protected $table = 'services';

    public function lits(): HasMany
    {
        return $this->hasMany(Lit::class, 'id_service');
    }
}
