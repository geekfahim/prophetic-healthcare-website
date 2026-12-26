<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->json('draft');
            $table->json('published')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('revision')->default(0);
            $table->timestamps();
        });

        foreach (array_reverse(require database_path('data/blog-posts.php')) as $slug => $post) {
            $snapshot = json_encode($post, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            DB::table('blog_posts')->insert([
                'slug' => $slug, 'draft' => $snapshot, 'published' => $snapshot,
                'published_at' => '2026-08-30 00:00:00', 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
