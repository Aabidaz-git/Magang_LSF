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
        // Tambah kolom role & profil ke tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('pengunjung')->after('email'); // admin, tenaga_sensor, pengunjung
            $table->string('nip')->nullable()->after('role');
            $table->string('organization')->nullable()->after('nip');
            $table->string('phone')->nullable()->after('organization');
            $table->boolean('is_active')->default(true)->after('phone');
            $table->string('avatar_initials', 5)->nullable()->after('is_active');
        });

        // Tambah kolom user_id & submission_status ke tabel videos
        Schema::table('videos', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')->after('id');
            $table->string('submission_status')->default('submitted')->after('status');
            // submitted, under_review, completed, rejected
            $table->string('submitted_by_name')->nullable()->after('submission_status');
            $table->string('submitted_by_organization')->nullable()->after('submitted_by_name');
            $table->text('rejection_reason')->nullable()->after('reviewer_notes');
        });

        // Tabel pengaturan landing page (dikelola Admin)
        Schema::create('landing_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Log aktivitas user (audit trail)
        Schema::create('user_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('user_name');
            $table->string('user_role')->default('pengunjung');
            $table->string('action');
            $table->string('module')->nullable();
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_activity_logs');
        Schema::dropIfExists('landing_page_settings');

        Schema::table('videos', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'submission_status', 'submitted_by_name', 'submitted_by_organization', 'rejection_reason']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nip', 'organization', 'phone', 'is_active', 'avatar_initials']);
        });
    }
};

