<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'user_id',
    ];

    // Relasi ke user pemilik dokumen
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke riwayat revisi dokumen
    public function revisions(): HasMany
    {
        return $this->hasMany(DocumentRevision::class);
    }
}