<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'abstract',
        'content',
        'keywords',
        'doi',
        'pdf_file',
        'cover_image',
        'status',
        'issue_id',
        'category_id',
        'user_id',
        'page_start',
        'page_end',
        'published_date',
        'views',
        'downloads',
    ];

    protected $casts = [
        'published_date' => 'date',
        'page_start' => 'integer',
        'page_end' => 'integer',
        'views' => 'integer',
        'downloads' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = $article->generateSlug();
            }
        });

        static::updating(function ($article) {
            if ($article->isDirty('title') && empty($article->slug)) {
                $article->slug = $article->generateSlug();
            }
        });
    }

    public function generateSlug()
    {
        $baseSlug = Str::slug($this->title);
        $timestamp = now()->format('Y-m-d');
        $slug = $baseSlug . '-' . $timestamp;
        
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

    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'article_author')
                    ->withPivot('is_corresponding_author', 'author_order')
                    ->withTimestamps();
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('published_date', 'desc');
    }

    public function incrementViews()
    {
        $this->increment('views');
    }

    public function incrementDownloads()
    {
        $this->increment('downloads');
    }
} 