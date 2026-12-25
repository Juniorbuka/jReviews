<?php

namespace Jevo\JReviews\Models;

use EvolutionCMS\Models\SiteContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewRating extends Model
{
    protected $table = 'jreviews_ratings';

    protected $primaryKey = 'rid';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'rid',
        'positive',
        'negative',
        'sorter',
        'rating',
        'total',
        'updated_at',
    ];

    protected $casts = [
        'rid' => 'integer',
        'positive' => 'float',
        'negative' => 'float',
        'sorter' => 'float',
        'rating' => 'float',
        'total' => 'integer',
        'updated_at' => 'datetime',
    ];

    public function resource(): BelongsTo
    {
        return $this->belongsTo(SiteContent::class, 'rid', 'id');
    }

    public function scopeTopRated(Builder $query): Builder
    {
        return $query->where('total', '>', 0)->orderByDesc('sorter')->orderByDesc('total');
    }

    public function getRelratingAttribute(): float
    {
        $max = max(1, (int) config('jevo.jreviews.max_rate', 5));

        return round(min(100.0, max(0.0, ($this->rating / $max) * 100.0)), 2);
    }
}
