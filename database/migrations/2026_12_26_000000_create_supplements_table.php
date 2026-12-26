<?php

use App\Models\CmsPage;
use App\Models\Supplement;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $snapshot = CmsPage::forPublicPage('supplements', true)?->published ?? [];
        $products = Supplement::legacyRows($snapshot);

        Schema::create('supplements', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->string('name_bn', 255);
            $table->string('name_en', 255);
            $table->string('size_bn', 120)->nullable();
            $table->string('size_en', 120)->nullable();
            $table->text('description_bn')->nullable();
            $table->text('description_en')->nullable();
            $table->unsignedInteger('price');
            $table->foreignUuid('image_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('supplements')->insert(array_map(fn (array $product) => $product + [
            'created_at' => $now, 'updated_at' => $now,
        ], $products));
    }

    public function down(): void
    {
        Schema::dropIfExists('supplements');
    }
};
