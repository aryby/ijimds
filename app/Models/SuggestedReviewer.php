<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuggestedReviewer extends Model
{
    protected $fillable = [
        'submission_id', 'firstname', 'lastname', 'email', 'affiliation', 'notes',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}
