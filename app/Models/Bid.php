<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Bid extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'details',
        'submission_deadline',
        'is_open'
    ];

    protected $casts = [
        'submission_deadline' => 'date',
        'is_open' => 'boolean',
    ];

    public function submissions(): HasMany
    {
        return $this->hasMany(BidSubmission::class);
    }

    public function segments() : MorphToMany { return $this->morphToMany(Segment::class, 'segmentable', 'segmentables'); }

}
