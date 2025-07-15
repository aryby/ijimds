<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name', 'email', 'subject', 'message', 'status',
    ];

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
