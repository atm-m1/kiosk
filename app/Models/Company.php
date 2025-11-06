<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Company extends Model
{

public function segments() : MorphToMany { return $this->morphToMany(Segment::class, 'segmentable', 'segmentables'); }
}
