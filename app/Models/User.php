<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /**
     * The table associated with the model.
     */
    protected $table = 'usuarios';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'id_usuario';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'nombre_usuario',
        'contrasena',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'contrasena',
    ];

    /**
     * Get the password for the user (used by Laravel Auth).
     */
    public function getAuthPassword(): string
    {
        return $this->contrasena;
    }

    /**
     * Get the profile associated with this user.
     */
    public function perfil(): HasOne
    {
        return $this->hasOne(PerfilUsuario::class, 'usuario_id', 'id_usuario');
    }
}
