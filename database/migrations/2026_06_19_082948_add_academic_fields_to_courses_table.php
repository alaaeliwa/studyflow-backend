<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('academic_period')->nullable()->after('image_url'); // e.g. "2023 Fall"
            $table->string('final_grade')->nullable()->after('academic_period'); // e.g. "A+", "92"
            $table->boolean('is_prior_completed')->default(false)->after('final_grade'); // prior-completed flag
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['academic_period', 'final_grade', 'is_prior_completed']);
        });
    }
};
