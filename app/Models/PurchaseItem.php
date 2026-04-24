<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    protected $table = 'purchases_items';

    protected $guarded = [];

    protected $casts = [
        'cost' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'stock' => 'integer',
        'quantity' => 'integer',
    ];

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchases::class, 'purchase_id');
    }

    public function drug(): BelongsTo
    {
        return $this->belongsTo(Drugs::class, 'drug_id');
    }
}
