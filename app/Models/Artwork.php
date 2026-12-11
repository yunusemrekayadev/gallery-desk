<?php

namespace App\Models;

use Database\Factories\ArtworkFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Artwork extends Model
{
    /** @use HasFactory<ArtworkFactory> */
    use HasFactory;

    private const DEMO_IMAGES = ['still-ring', 'folded-shadow', 'shoreline-weave'];

    protected $fillable = ['artist', 'title_en', 'title_tr', 'medium_en', 'medium_tr', 'year', 'dimensions', 'position'];

    protected function casts(): array
    {
        return ['year' => 'integer', 'position' => 'integer'];
    }

    #[Scope]
    protected function displayOrder(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    public function exhibition(): BelongsTo
    {
        return $this->belongsTo(Exhibition::class);
    }

    public function localized(string $field, ?string $locale = null): string
    {
        return (string) $this->getAttribute($field.'_'.($locale ?? app()->getLocale()));
    }

    public function demoImageUrl(): ?string
    {
        return in_array($this->demo_image, self::DEMO_IMAGES, true)
            ? asset('images/'.$this->demo_image.'.webp')
            : null;
    }
}
