<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Drugs extends Model
{
    protected $guarded = [];

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class, 'drug_id');
    }
}
