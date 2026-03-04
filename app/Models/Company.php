<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Company extends Authenticatable implements JWTSubject
{
    protected $table = 'company';

    protected $fillable = [
        'name',
        'cnpj',
        'street',
        'number',
        'neighborhood',
        'city',
        'state',
        'country',
        'email',
        'password',
    ];

    protected $primaryKey = 'id';

    protected $hidden = [
        'password'
    ];

    /**
     * Get the identifier that will be stored in the JWT token.
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return an array with custom claims to be added to the JWT token.
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
