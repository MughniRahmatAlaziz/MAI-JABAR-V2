<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address',
        'regency', // Ditambahkan
        'phone',
        'profession',
        'document_path',
        'business_type',
        'species',
        'business_name', 
        'institution_name', 
        'production_capacity',
        'is_recommended', 
        'member_id',
        'card_expires_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}