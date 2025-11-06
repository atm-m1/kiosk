<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobVacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'workforce_id', 'description', 'responsibilities', 'qualifications', 'closing_date'
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'qualifications' => 'array',
        'closing_date' => 'date',
    ];

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}