<?php

namespace App\Models;

use Database\Factories\ExhibitionFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Exhibition extends Model
{
    /** @use HasFactory<ExhibitionFactory> */
    use HasFactory;

    protected $fillable = [
        'slug', 'title_en', 'title_tr', 'description_en', 'description_tr',
        'venue_en', 'venue_tr', 'starts_on', 'ends_on',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'immutable_date',
            'ends_on' => 'immutable_date',
            'published_at' => 'immutable_datetime',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function artworks(): HasMany
    {
        return $this->hasMany(Artwork::class);
    }

    public function cover(): HasOne
    {
        return $this->hasOne(Artwork::class)->ofMany(['position' => 'min', 'id' => 'min'], function (Builder $query): void {
            $query->where(fn (Builder $image) => $image->whereNotNull('image_path')->orWhereNotNull('demo_image'));
        });
    }

    public function visible(): bool
    {
        return $this->published_at !== null && $this->published_at->lte(now());
    }

    public function localized(string $field, ?string $locale = null): string
    {
        return (string) $this->getAttribute($field.'_'.($locale ?? app()->getLocale()));
    }
}
