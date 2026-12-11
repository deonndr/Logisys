<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['bin_code', 'zone', 'max_capacity'])]
class Location extends Model
{
    protected $primaryKey = 'location_id';

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'location_id', 'location_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'max_capacity' => 'integer',
        ];
    }
}
