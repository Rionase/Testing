<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * @property int $id
 * @property int $id_user
 * @property string $email
 * @property string $password
 * @property string $google_id
 * @property string $google_email
 * @property string $google_token
 * @property string $name
 * @property string $phone
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 *
 * @property User $user
 */
class Customer extends Authenticatable implements JWTSubject
{
    use Notifiable, SoftDeletes;

    protected $table = 'customer';

    protected $fillable = [
        'id_user',
        'email',
        'password',
        'google_id',
        'google_email',
        'google_token',
        'name',
        'phone',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return int
     */
    public function getJWTIdentifier(): int
    {
        return $this->user->id;
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'id_user' => $this->user->id,
            'id_role' => $this->user->id_role,
            'role_name' => $this->user->role->name,
        ];
    }

    protected function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
