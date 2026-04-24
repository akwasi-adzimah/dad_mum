<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    // all should be fillable;
    protected $guarded = [];

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescriptions::class, 'patient_id');
    }
}


