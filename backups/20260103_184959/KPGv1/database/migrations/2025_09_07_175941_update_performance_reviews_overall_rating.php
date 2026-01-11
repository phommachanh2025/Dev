<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_reviews', function (Blueprint $table) {
            // Drop the enum column and create a decimal column
            $table->dropColumn('overall_rating');
        });
        
        Schema::table('performance_reviews', function (Blueprint $table) {
            // Add the decimal overall_rating column
            $table->decimal('overall_rating', 3, 1)->nullable()->after('review_period_end');
        });
    }

    public function down(): void
    {
        Schema::table('performance_reviews', function (Blueprint $table) {
            $table->dropColumn('overall_rating');
        });
        
        Schema::table('performance_reviews', function (Blueprint $table) {
            $table->enum('overall_rating', ['excellent', 'good', 'satisfactory', 'needs_improvement', 'unsatisfactory'])->nullable()->after('review_period_end');
        });
    }
};