<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    protected $table = 'usuarios';
    protected $primaryKey = 'cod_usuario';
    protected $fillable = ['cod_rol', 'nombre_usuario', 'nombre_completo', 'email', 'password'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $with = ['roles'];

    public function roles()
    {
        return $this->belongsTo(Rol::class, 'cod_rol', 'cod_rol');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
