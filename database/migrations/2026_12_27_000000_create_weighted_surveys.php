<?php

use App\Models\Survey;
use App\Services\SurveyDefinition;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $legacy = DB::table('website_settings')->where('section', 'survey')->value('content');
        $surveys = SurveyDefinition::importLegacy($legacy ? json_decode($legacy, true, flags: JSON_THROW_ON_ERROR) : []);

        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->json('draft');
            $table->unsignedInteger('position')->index();
            $table->unsignedInteger('revision')->default(0);
            $table->boolean('enabled')->default(false);
            $table->unsignedBigInteger('current_publication_id')->nullable();
            $table->timestamps();
        });
        Schema::create('survey_publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->json('definition');
            $table->timestamps();
            $table->unique(['survey_id', 'version']);
        });
        Schema::create('survey_metrics', function (Blueprint $table) {
            $table->foreignId('publication_id')->constrained('survey_publications')->cascadeOnDelete();
            $table->string('bucket', 64);
            $table->unsignedBigInteger('count')->default(0);
            $table->primary(['publication_id', 'bucket']);
        });
        Schema::create('survey_attempts', function (Blueprint $table) {
            $table->char('token_hash', 64)->primary();
            $table->foreignId('publication_id')->constrained('survey_publications')->cascadeOnDelete();
            $table->timestamp('expires_at')->index();
            $table->boolean('completed')->default(false);
        });

        DB::transaction(function () use ($surveys) {
            foreach ($surveys as $position => $entry) {
                $survey = Survey::create(['draft' => $entry['draft'], 'position' => $position + 1, 'enabled' => $entry['enabled']]);
                if ($entry['published'] !== null) {
                    $publication = $survey->publications()->create(['version' => 1, 'definition' => $entry['published']]);
                    $survey->update(['current_publication_id' => $publication->id]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_attempts');
        Schema::dropIfExists('survey_metrics');
        Schema::dropIfExists('survey_publications');
        Schema::dropIfExists('surveys');
    }
};
