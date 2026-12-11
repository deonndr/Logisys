<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['sku', 'category_id', 'product_name', 'uom', 'safety_stock'])]
class Product extends Model
{
    protected $primaryKey = 'product_id';

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function poDetails(): HasMany
    {
        return $this->hasMany(PoDetail::class, 'product_id', 'product_id');
    }

    public function soDetails(): HasMany
    {
        return $this->hasMany(SoDetail::class, 'product_id', 'product_id');
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'product_id', 'product_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'safety_stock' => 'integer',
        ];
    }
}
