<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    // ...

    protected $fillable = [
        'nombre',
        'apellidos',
        'telefono',
        'correo',
        'fecha_nacimiento',
        'nota_media',
        'experiencia',
        'formacion',
        'habilidades',
        'fotografia', 
    ];
}