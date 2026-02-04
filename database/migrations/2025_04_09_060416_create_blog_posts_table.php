<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();

            // Content and Metadata
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->text('excerpt')->nullable();

             // SEO Fields
             $table->string('meta_title')->nullable();
             $table->text('meta_description')->nullable();
             $table->string('og_title')->nullable();
             $table->text('og_description')->nullable();
             $table->string('og_image')->nullable();
             $table->string('twitter_title')->nullable();
             $table->text('twitter_description')->nullable();
             $table->string('twitter_image')->nullable();

            // Media Upload
            $table->string('featured_image')->nullable(); 
            $table->json('attachments')->nullable(); 

            // Post Categorization and Tags 
            $table->string('categories')->nullable(); 
            $table->string('tags')->nullable(); 

            // Scheduling & Publishing
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
