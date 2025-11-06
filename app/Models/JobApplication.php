<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_vacancy_id', 'user_id', 'cover_letter', 'resume_path', 'additional_data'
    ];

    protected $casts = [
        'additional_data' => 'array',
    ];

    public function vacancy()
    {
        return $this->belongsTo(JobVacancy::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}