<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Article;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        // Generate slugs for existing articles
        Article::whereNull('slug')->each(function ($article) {
            $baseSlug = Str::slug($article->title);
            $timestamp = $article->created_at->format('Y-m-d');
            $slug = $baseSlug . '-' . $timestamp;
            
            // Check if slug already exists and make it unique
            $count = 1;
            $originalSlug = $slug;
            
            while (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            
            $article->update(['slug' => $slug]);
        });

        // Make slug unique and not nullable
        Schema::table('articles', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
