<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'volume',
        'issue_number',
        'title',
        'slug',
        'description',
        'publication_date',
        'status',
        'cover_image',
        'pdf_file',
    ];

    protected $casts = [
        'publication_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($issue) {
            if (empty($issue->slug)) {
                $issue->slug = $issue->generateSlug();
            }
        });

        static::updating(function ($issue) {
            if ($issue->isDirty('title') && empty($issue->slug)) {
                $issue->slug = $issue->generateSlug();
            }
        });
    }

    public function generateSlug()
    {
        $baseSlug = Str::slug("volume-{$this->volume}-issue-{$this->issue_number}");
        $slug = $baseSlug;
        
        // Check if slug already exists and make it unique
        $count = 1;
        $originalSlug = $slug;
        
        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? 0)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        
        return $slug;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('publication_date', 'desc');
    }

    public function getFullTitleAttribute()
    {
        return "Vol. {$this->volume} No. {$this->issue_number} - {$this->title}";
    }
}
