<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SideBar extends Model
{
    protected $fillable = [
        'editor_in_chief',
        'university',
        'country',
        'frequency',
        'submission_to_first_decision',
        'submission_to_acceptance',
        'accept_to_publish',
        'acceptance_rate',
        'issn',
    ];
}
