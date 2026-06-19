<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    protected $fillable = ['name', 'description', 'website'];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
