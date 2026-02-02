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
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('payment_type', ['monthly', 'daily'])->default('monthly')->after('employee_id');
            $table->integer('days_worked')->nullable()->after('payment_type');
            $table->decimal('daily_rate', 10, 2)->nullable()->after('days_worked');
            $table->date('from_date')->nullable()->after('daily_rate');
            $table->date('to_date')->nullable()->after('from_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'days_worked', 'daily_rate', 'from_date', 'to_date']);
        });
    }
};
