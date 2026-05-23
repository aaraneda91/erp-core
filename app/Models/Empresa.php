<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empresa extends Model
{
    use SoftDeletes;
    
    public function usuarios()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('es_propietario')
            ->withTimestamps();
    }

    protected $table = 'empresas';

    protected $fillable = [
        'nombre',
        'slug',
        'rut',
        'correo',
        'telefono',
        'activo'
    ];
}
