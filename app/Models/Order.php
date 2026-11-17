<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'user_id',
        'nama_pelanggan',
        'tipe_pesanan',
        'nomor_meja',
        'total_subtotal',
        'pajak_nominal',
        'diskon_nominal',
        'grand_total',
        'metode_bayar',
        'uang_dibayar',
        'uang_kembali',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_subtotal' => 'decimal:2',
            'pajak_nominal' => 'decimal:2',
            'diskon_nominal' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'uang_dibayar' => 'decimal:2',
            'uang_kembali' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    // Format nomor nota: INV-POS-YYYYMMDD-XXXX
    public static function generateInvoiceNumber(?Carbon $date = null): string
    {
        $targetDate = $date ?? now();
        $datePrefix = 'INV-POS-' . $targetDate->format('Ymd') . '-';

        $latestOrder = self::withTrashed()
            ->where('invoice_number', 'like', $datePrefix . '%')
            ->orderByDesc('invoice_number')
            ->lockForUpdate()
            ->first();

        if (! $latestOrder) {
            $nextSequence = 1;
        } else {
            $lastSuffix = (int) substr($latestOrder->invoice_number, -4);
            $nextSequence = $lastSuffix + 1;
        }

        return $datePrefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
