<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingList extends Model
{
    protected $attributes = [
        'status' => 'quiero_leer',
    ];

    protected $fillable = [
        'user_id',
        'book_key',
        'title',
        'author',
        'cover_url',
        'first_publish_year',
        'status',
    ];

    /**
     * Status labels in Spanish
     */
    public const STATUS_LABELS = [
        'quiero_leer' => 'Para leer',
        'leyendo'     => 'Leyendo',
        'leido'       => 'Leído',
    ];

    /**
     * Status badge CSS classes
     */
    public const STATUS_CLASSES = [
        'quiero_leer' => 'badge-want',
        'leyendo'     => 'badge-reading',
        'leido'       => 'badge-done',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to filter by reading status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get the human-readable label for the current status
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * Get the CSS class for the current status badge
     */
    public function getStatusClassAttribute(): string
    {
        return self::STATUS_CLASSES[$this->status] ?? 'badge-want';
    }
}
