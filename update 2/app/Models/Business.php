<?php

namespace App\Models;

use App\Models\User; // 🔥 TAMBAHIN BARIS INI BRO
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'status',
        'address',
        'regency',
        'phone',
        'is_recommended'
    ];

    public function user(): BelongsTo
    {
        // Baris ini sekarang jadi bener karena 'User' udah di-import
        return $this->belongsTo(User::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'business_category');
    }
}
