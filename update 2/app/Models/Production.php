<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'species',
        'quantity_in_kg',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}