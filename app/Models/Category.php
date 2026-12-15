<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        $flush = static function (): void {
            Cache::forget('categories.all');
            Cache::forget('landing.catalog');
        };

        static::saved($flush);
        static::deleted($flush);
    }

    protected $table = 'category';
    protected $primaryKey = 'id_category';
    public $timestamps = false;

    protected $fillable = [
        'name_category',
        'description',
        'icon_category',
    ];

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'id_category', 'id_category');
    }
}
