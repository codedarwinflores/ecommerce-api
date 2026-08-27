<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     title="Usuario",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Darwin Pérez"),
 *     @OA\Property(property="email", type="string", format="email", example="darwin@example.com"),
 *     @OA\Property(property="phone", type="string", example="+503 7000-0000"),
 *     @OA\Property(property="address", type="string", example="San Salvador, El Salvador"),
 *     @OA\Property(property="created_at", type="string", format="date-time")
 * )
 */
class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Identificador que se guarda en el "sub" claim del JWT.
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Claims personalizados agregados al payload del JWT.
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
