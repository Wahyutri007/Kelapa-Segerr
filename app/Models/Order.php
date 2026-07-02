<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'fulfillment_method',
        'payment_method',
        'status',
        'notes',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function whatsappUrl(): string
    {
        $lines = [
            "Halo Kelapa Seger, saya mau checkout pesanan {$this->order_number}.",
            '',
            "Nama: {$this->customer_name}",
            "No HP: {$this->customer_phone}",
            "Alamat: {$this->customer_address}",
            "Metode: ".strtoupper($this->fulfillment_method),
            "Pembayaran: ".strtoupper($this->payment_method),
            '',
            'Pesanan:',
        ];

        foreach ($this->items as $item) {
            $lines[] = "- {$item->product_name} x{$item->quantity} = Rp".number_format($item->subtotal, 0, ',', '.');
        }

        $lines[] = '';
        $lines[] = 'Total: Rp'.number_format($this->total, 0, ',', '.');

        if ($this->notes) {
            $lines[] = "Catatan: {$this->notes}";
        }

        return 'https://wa.me/6285263000915?text='.rawurlencode(implode("\n", $lines));
    }
}
