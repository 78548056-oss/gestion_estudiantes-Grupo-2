<?php

namespace App\Models;
use App\Models\Estudiante;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;
    public function estudiantes()
    {
        return $this->belongsToMany(Estudiante::class)->withTimestamps();
    }
}
