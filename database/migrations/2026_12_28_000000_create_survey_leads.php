<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained('survey_publications');
            $table->string('name', 120);
            $table->string('phone', 11)->index();
            $table->string('category_bn', 100);
            $table->string('category_en', 100);
            $table->string('consent_locale', 2);
            $table->timestamp('consented_at');
            $table->timestamp('completed_at')->nullable();
            $table->unsignedSmallInteger('obtained_score')->nullable();
            $table->unsignedSmallInteger('possible_score')->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('result_bn', 120)->nullable();
            $table->string('result_en', 120)->nullable();
            $table->timestamps();
        });

        Schema::table('survey_attempts', function (Blueprint $table) {
            $table->foreignId('lead_id')->nullable()->constrained('survey_leads')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('survey_attempts', fn (Blueprint $table) => $table->dropConstrainedForeignId('lead_id'));
        Schema::dropIfExists('survey_leads');
    }
};
