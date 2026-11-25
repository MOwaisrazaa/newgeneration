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
        Schema::table('carousel_slides', function (Blueprint $table) {
            if (!Schema::hasColumn('carousel_slides', 'mobile_image_name')) {
                $table->string('mobile_image_name', 100)->nullable()->after('image_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carousel_slides', function (Blueprint $table) {
            if (Schema::hasColumn('carousel_slides', 'mobile_image_name')) {
                $table->dropColumn('mobile_image_name');
            }
        });
    }
};
