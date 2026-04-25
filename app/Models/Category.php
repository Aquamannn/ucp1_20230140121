<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    use HasFactory;

    // Sesuaikan sama nama tabel di database lo tadi
    protected $table = 'categories';
    
    protected $fillable = ['title', 'user_id'];

    // Relasi balik ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Todo (Satu kategori punya banyak daftar tugas)
    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class);
    }
}