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
        Schema::table('videos', function (Blueprint $table) {
            $table->unsignedInteger('duration_seconds')->default(0)->after('duration');
            $table->string('video_codec', 50)->nullable()->after('resolution');
            $table->string('audio_codec', 50)->nullable()->after('video_codec');
            $table->string('frame_rate', 30)->nullable()->after('audio_codec');
            $table->string('producer_director')->nullable()->after('submitted_by_organization');
            $table->unsignedSmallInteger('production_year')->nullable()->after('producer_director');
            $table->string('origin_country', 100)->default('Indonesia')->after('production_year');
            $table->string('language', 100)->default('Indonesia')->after('origin_country');
            $table->text('synopsis')->nullable()->after('language');
            $table->string('ai_model', 50)->default('qwen-vl')->after('confidence_rate');
            $table->json('ai_comparison_results')->nullable()->after('ai_model');
            $table->string('stls_number')->nullable()->unique()->after('ticket_id');
            $table->string('registration_number')->nullable()->after('stls_number');
            $table->timestamp('esias_synced_at')->nullable()->after('verified_at');
        });

        Schema::table('scene_reports', function (Blueprint $table) {
            $table->unsignedInteger('start_seconds')->default(0)->after('timecode');
            $table->unsignedInteger('end_seconds')->default(0)->after('start_seconds');
            $table->string('end_timecode', 20)->nullable()->after('end_seconds');
            $table->string('ai_model', 50)->default('qwen-vl')->after('risk_level');
            $table->float('confidence')->default(90.0)->after('ai_model');
            $table->string('censor_category', 100)->nullable()->after('tag');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scene_reports', function (Blueprint $table) {
            $table->dropColumn([
                'start_seconds',
                'end_seconds',
                'end_timecode',
                'ai_model',
                'confidence',
                'censor_category',
            ]);
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->dropUnique(['stls_number']);
            $table->dropColumn([
                'duration_seconds',
                'video_codec',
                'audio_codec',
                'frame_rate',
                'producer_director',
                'production_year',
                'origin_country',
                'language',
                'synopsis',
                'ai_model',
                'ai_comparison_results',
                'stls_number',
                'registration_number',
                'esias_synced_at',
            ]);
        });
    }
};
