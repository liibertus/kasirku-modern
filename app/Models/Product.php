<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'kode_produk',
        'nama_produk',
        'harga_jual',
        'harga_pokok',
        'stok',
        'unit',
    ];

    protected function casts(): array
    {
        return [
            'harga_jual' => 'decimal:2',
            'harga_pokok' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'product_id');
    }

    public function getMarginNominalAttribute(): float
    {
        return (float) $this->harga_jual - (float) $this->harga_pokok;
    }

    public function getMarginPersenAttribute(): float
    {
        if ((float) $this->harga_jual <= 0) {
            return 0;
        }
        return round((($this->harga_jual - $this->harga_pokok) / $this->harga_jual) * 100, 1);
    }
}
