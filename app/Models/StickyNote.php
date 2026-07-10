<?php

namespace App\Models;

use Database\Factories\StickyNoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StickyNote extends Model
{
    /** @use HasFactory<StickyNoteFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'color',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->id);
    }
}
