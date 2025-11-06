<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;


class Segment extends Model
{
    protected $fillable = [
        'name',
        'description',
        'parent_id',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Segment::class, 'parent_id');
    }
    public function children(): HasMany
    {
        return $this->hasMany(Segment::class, 'parent_id');
    }

    // public function segmentable()
    // {
    //     return $this->hasMany(Segmentable::class);
    // }

    // public function progenitor()
    // {
    //     return $this->parent ? $this->parent->progenitor() : $this->name;
    // }

    public function ancestry(): array
    {
        $ancestors = [];
        $current = $this;

        while ($current) {
            $ancestors[] = $current;
            $current = $current->parent;
        }
        return array_reverse($ancestors); // from root to current
    }

    public function getAncestryAttribute(): string
    {
        return collect($this->ancestry())
            ->pluck('name')
            ->implode(' > ');
    }


    public function getProgenitorAttribute(): ?string
    {
        return strtolower(trim($this->ancestry()[0]->name ?? $this->name));
        // return $this->parent ? $this->parent->progenitor : $this->name;
    }


    public function bids()
    {
        return $this->morphedByMany(Bid::class, 'segmentable', 'segmentables');
    }

    public function companies()
    {
        return $this->morphedByMany(Company::class, 'segmentable', 'segmentables');
    }
    public function products()
    {
        return $this->morphedByMany(Product::class, 'segmentable', 'segmentables');
    }
}
