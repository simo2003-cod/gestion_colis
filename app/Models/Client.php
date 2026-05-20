<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'address_line',
        'city',
        'postal_code',
    ];

    public function parcels(): HasMany
    {
        return $this->hasMany(Parcel::class);
    }
}
