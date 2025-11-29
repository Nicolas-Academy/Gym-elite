<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; 

use App\Models\Cliente;
use App\Models\Entrenador;
use App\Models\TipoEntrenamiento;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = ['cliente_id', 'entrenador_id', 'tipo_entrenamiento_id', 'fecha'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }

    public function tipoEntrenamiento()
    {
        return $this->belongsTo(TipoEntrenamiento::class);
    }
}
