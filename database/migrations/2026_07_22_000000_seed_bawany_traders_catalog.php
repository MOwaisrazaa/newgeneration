<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Course;
use App\Models\FooterSetting;

return new class extends Migration
{
    public function up(): void
    {
        // Obsolete demo catalog seeding migration - neutralized for production safety.
    }

    public function down(): void
    {
        // Obsolete demo catalog seeding migration - neutralized for production safety.
    }
};
