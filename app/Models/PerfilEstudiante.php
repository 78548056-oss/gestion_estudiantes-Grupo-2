<?php

namespace App\Models;
use App\Models\Estudiante;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerfilEstudiante extends Model
{
    use HasFactory;
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }
}
