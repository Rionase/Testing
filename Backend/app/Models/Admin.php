<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $id_user
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 */
class Admin extends Model
{
    use SoftDeletes;

    protected $table = 'admin';

    protected $fillable = [
        'id_user'
    ];

    protected function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
