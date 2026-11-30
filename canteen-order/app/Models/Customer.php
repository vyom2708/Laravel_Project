<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    public const TYPES = ['Student', 'Faculty', 'Staff', 'Guest'];

    protected $fillable = [
        'name', 'customer_type', 'identifier', 'phone', 'email',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
