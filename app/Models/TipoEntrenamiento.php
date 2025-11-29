<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoEntrenamiento extends Model
{
    use HasFactory;

    
    protected $table = 'tipos_entrenamientos';

    protected $fillable = ['nombre', 'tokens_requeridos', 'duracion_minutos', 'multiplicador'];

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}
