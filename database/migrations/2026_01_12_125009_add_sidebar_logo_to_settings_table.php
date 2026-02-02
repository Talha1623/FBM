<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add default sidebar logo setting
        DB::table('settings')->insertOrIgnore([
            ['key' => 'sidebar_logo_path', 'value' => 'images/WhatsApp Image 2026-01-05 at 2.18.52 PM.jpeg', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->where('key', 'sidebar_logo_path')->delete();
    }
};
