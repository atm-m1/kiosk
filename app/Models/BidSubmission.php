<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BidSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'bid_id', 'user_id', 'company_name', 'contact_person', 'contact_email',
        'contact_phone', 'proposal_summary', 'proposal_file_path', 'additional_data'
    ];

    protected $casts = [
        'additional_data' => 'array',
    ];

    public function bid()
    {
        return $this->belongsTo(Bid::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}