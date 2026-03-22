<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerfilUsuario extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'perfil_usuario';

    /**
     * Indicates if the model should be timestamped.
     * The table uses its own fecha_registro / ultima_actualizacion columns.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'usuario_id',
        'nombres',
        'apellidos',
        'dni',
        'email',
        'telefono',
        'cargo',
        'estado',
    ];

    /**
     * Get the user that owns the profile.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id_usuario');
    }
}
