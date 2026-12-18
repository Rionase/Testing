<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property int $price
 * @property int $quantity
 * @property int $lock_quantity
 * @property int $shipped_quantity
 * @property string $thumbnail_location
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 * @property int $updated_by
 */
class Product extends Model
{
    use SoftDeletes;

    protected $table = 'product';

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'lock_quantity',
        'shipped_quantity',
        'thumbnail_location',
        'updated_by',
    ];
}
