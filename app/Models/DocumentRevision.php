<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'user_id',
        'content_snapshot',
        'version_name',
    ];

    // Relasi kembali ke dokumen utama
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    // Relasi ke user yang melakukan revisi
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}