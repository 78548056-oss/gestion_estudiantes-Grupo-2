<?php

namespace App\Models;
use App\Models\Curso;
use App\Models\Matricula;
use App\Models\PerfilEstudiante;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'carrera',
        'ciclo',
        'telefono',
    ];
    public function perfil()
    {
        return $this->hasOne(PerfilEstudiante::class);
    }
    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }
    public function cursos()
    {
        return $this->belongsToMany(Curso::class)->withTimestamps();
    }
}