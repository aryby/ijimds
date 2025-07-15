<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'affiliation',
        'country',
        'bio',
        'orcid',
        'profile_image',
        'is_active',
        'is_editorial_board',
        'editorial_role',
        'user_id',
        'specialization',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_editorial_board' => 'boolean',
    ];

    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_author')
                    ->withPivot('is_corresponding_author', 'author_order')
                    ->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeEditorialBoard($query)
    {
        return $query->where('is_editorial_board', true);
    }
}
