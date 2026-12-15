<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Product extends Model
{
    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('landing.catalog'));
        static::deleted(fn () => Cache::forget('landing.catalog'));
    }

    protected $table = 'product';
    protected $primaryKey = 'id_product';
    public $timestamps = false;

    protected $fillable = [
        'id_farm',
        'id_category',
        'product_image',
        'product_name',
        'price_per_kg',
        'stock_qty',
        'harvest_date',
        'description',
        'is_available',
        'type_product',
        'rating',
    ];

    protected $casts = [
        'price_per_kg' => 'decimal:2',
        'stock_qty' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_available' => 'boolean',
        'harvest_date' => 'date',
    ];

    // Jumlah (kg, bilangan bulat) maksimum yang boleh dipesan saat ini.
    public function maxOrderQty(): int
    {
        return $this->is_available ? (int) floor((float) $this->stock_qty) : 0;
    }

    /**
     * Ambil produk tersedia (is_available = true, stock_qty > 0), opsional filter kategori.
     *
     * @return Collection<int, Product>
     */
    public static function getByCategory(?int $categoryId = null): Collection
    {
        return static::with(['category', 'farm.farmer.user'])
            ->where('is_available', true)
            ->where('stock_qty', '>', 0)
            ->when($categoryId, fn($query) => $query->where('id_category', $categoryId))
            ->orderBy('id_product', 'desc')
            ->get();
    }

    /**
     * @return BelongsTo<Farm, $this>
     */
    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class, 'id_farm', 'id_farm');
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_category', 'id_category');
    }

    /**
     * @return HasMany<CartItem, $this>
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'id_product', 'id_product');
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'id_product', 'id_product');
    }
}
