<?php

namespace Jevo\JReviews\Models;

use EvolutionCMS\Models\SiteContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $table = 'jreviews';

    protected $fillable = [
        'rid',
        'name',
        'email',
        'review',
        'reply',
        'image',
        'rate',
        'active',
        'ip_hash',
    ];

    protected $casts = [
        'rid' => 'integer',
        'rate' => 'integer',
        'active' => 'boolean',
    ];

    public function resource(): BelongsTo
    {
        return $this->belongsTo(SiteContent::class, 'rid', 'id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('active', false);
    }

    public function scopeForResource(Builder $query, int $resourceId): Builder
    {
        return $query->where('rid', $resourceId);
    }

    public function getRelratingAttribute(): float
    {
        $max = max(1, (int) config('jevo.jreviews.max_rate', 5));

        return round(min(100.0, max(0.0, ($this->rate / $max) * 100.0)), 2);
    }
}
