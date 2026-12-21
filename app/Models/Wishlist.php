<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    public const STATUSES = [
        'want_to_play' => 'Ingin Dimainkan',
        'playing' => 'Sedang Dimainkan',
        'completed' => 'Tamat',
        'on_hold' => 'Ditunda',
    ];

    public const PRIORITIES = [
        'high' => 'Tinggi',
        'medium' => 'Sedang',
        'low' => 'Rendah',
    ];

    protected $fillable = [
        'user_id',
        'game_id',
        'status',
        'priority',
        'target_price',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }
}
