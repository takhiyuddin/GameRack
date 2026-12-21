<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'rawg_id',
        'title',
        'slug',
        'summary',
        'summary_id',
        'description',
        'description_id',
        'cover_image',
        'release_date',
        'metacritic',
        'rating',
        'playtime',
        'developer',
        'publisher',
        'esrb_rating',
        'website_url',
        'screenshots',
        'is_featured',
        'is_published',
        'source',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'rating' => 'float',
            'screenshots' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'game_genre');
    }

    public function platforms(): BelongsToMany
    {
        return $this->belongsToMany(Platform::class, 'game_platform');
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function metacriticTone(): string
    {
        if ($this->metacritic === null) {
            return 'neutral';
        }
        if ($this->metacritic >= 80) {
            return 'green';
        }
        if ($this->metacritic >= 60) {
            return 'orange';
        }

        return 'red';
    }

    public function localizedSummary(string $lang = 'id'): string
    {
        if ($lang === 'en' && $this->source === 'rawg') {
            return (string) ($this->summary ?: '');
        }

        return (string) ($this->summary_id ?: ($this->summary ?: ''));
    }

    public function localizedDescription(string $lang = 'id'): string
    {
        if ($lang === 'en' && $this->source === 'rawg') {
            return (string) ($this->description ?: ($this->summary ?: ''));
        }

        return (string) ($this->description_id ?: ($this->description ?: ($this->summary_id ?: ($this->summary ?: ''))));
    }

    public function hasTranslationToggle(): bool
    {
        if ($this->source !== 'rawg' || empty($this->description_id)) {
            return false;
        }

        $original = trim((string) ($this->description ?: $this->summary));
        $translated = trim((string) $this->description_id);

        return $original !== '' && $translated !== '' && $original !== $translated;
    }
}
