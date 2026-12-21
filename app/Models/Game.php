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

    public static function cleanDisplayText(?string $text): string
    {
        $text = (string) $text;
        if ($text === '') {
            return '';
        }

        $text = preg_replace('/\*{2,}/', '', $text) ?? $text;
        $text = preg_replace('/\*\s+\*/', '', $text) ?? $text;
        $text = preg_replace('/^[ \t]*\*+[ \t]*/m', '', $text) ?? $text;
        $text = str_replace('*', '', $text);
        $text = preg_replace('/[ \t]{2,}/', ' ', $text) ?? $text;
        $text = preg_replace('/^[ \t]+/m', '', $text) ?? $text;

        return trim($text);
    }

    public function localizedSummary(string $lang = 'id'): string
    {
        if ($lang === 'en' && $this->source === 'rawg') {
            return self::cleanDisplayText($this->summary ?: '');
        }

        return self::cleanDisplayText($this->summary_id ?: ($this->summary ?: ''));
    }

    public function localizedDescription(string $lang = 'id'): string
    {
        if ($lang === 'en' && $this->source === 'rawg') {
            return self::cleanDisplayText($this->description ?: ($this->summary ?: ''));
        }

        return self::cleanDisplayText($this->description_id ?: ($this->description ?: ($this->summary_id ?: ($this->summary ?: ''))));
    }

    public function hasTranslationToggle(): bool
    {
        if ($this->source !== 'rawg' || empty($this->description_id)) {
            return false;
        }

        $original = self::cleanDisplayText($this->description ?: $this->summary);
        $translated = self::cleanDisplayText($this->description_id);

        return $original !== '' && $translated !== '' && $original !== $translated;
    }
}
