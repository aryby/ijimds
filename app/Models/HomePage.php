<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePage extends Model
{
    protected $fillable = [
        'title',
        'subtitle_1',
        'content_1',
        'subtitle_2',
        'content_2',
        'image',
    ];
}
