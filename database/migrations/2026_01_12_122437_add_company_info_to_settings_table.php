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
        // Add default company info settings
        DB::table('settings')->insertOrIgnore([
            ['key' => 'company_name', 'value' => 'Financial Ledger Report', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'company_email', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'company_phone', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'company_address', 'value' => '', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->whereIn('key', ['company_name', 'company_email', 'company_phone', 'company_address'])->delete();
    }
};
