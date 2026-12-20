<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $fillable = [
        'code',
        'label',
        'discount_type',
        'discount_value',
        'min_subtotal',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'min_subtotal' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function calculateDiscount(int $subtotal): int
    {
        if (! $this->is_active || $subtotal < $this->min_subtotal) {
            return 0;
        }

        if ($this->discount_type === 'percent') {
            return (int) round($subtotal * ($this->discount_value / 100));
        }

        return min($subtotal, (int) $this->discount_value);
    }
}
