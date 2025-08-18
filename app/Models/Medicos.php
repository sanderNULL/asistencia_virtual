<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicos extends Model
{
    // Opcional: si la tabla no se llama 'medicos' explícala aquí:
    // protected $table = 'medicos';
protected $fillable = ['nombre', 'especialidad', 'telefono', 'email'];
    // Opcional: si tienes campos asignables masivamente
    // protected $fillable = ['nombre', 'especialidad', 'telefono', 'email'];
}