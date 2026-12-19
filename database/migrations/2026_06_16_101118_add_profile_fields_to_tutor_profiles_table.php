<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->string('full_name')->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('cv_file')->nullable(); // PDF upload
            $table->json('certifications')->nullable(); // multiple cert files
            $table->json('languages')->nullable(); // languages spoken
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('phone')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('teaching_style')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        });
    }

    public function down(): void
    {
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'full_name', 'bio', 'profile_photo', 'cv_file',
                'certifications', 'languages', 'country', 'city',
                'phone', 'linkedin', 'teaching_style', 'status'
            ]);
        });
    }
};