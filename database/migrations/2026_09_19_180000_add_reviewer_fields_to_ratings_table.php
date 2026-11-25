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
        Schema::table('ratings', function (Blueprint $table) {
            if (!Schema::hasColumn('ratings', 'reviewer_name')) {
                $table->string('reviewer_name', 100)->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('ratings', 'reviewer_email')) {
                $table->string('reviewer_email', 150)->nullable()->after('reviewer_name');
            }
            if (!Schema::hasColumn('ratings', 'review_image')) {
                $table->string('review_image')->nullable()->after('reviewer_email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ratings', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('ratings', 'review_image')) {
                $columns[] = 'review_image';
            }
            if (Schema::hasColumn('ratings', 'reviewer_email')) {
                $columns[] = 'reviewer_email';
            }
            if (Schema::hasColumn('ratings', 'reviewer_name')) {
                $columns[] = 'reviewer_name';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
