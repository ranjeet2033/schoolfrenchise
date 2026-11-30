<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update mock_test_purchases
        if (Schema::hasTable('mock_test_purchases')) {
            if (!Schema::hasColumn('mock_test_purchases', 'customer_name')) {
                DB::statement("ALTER TABLE `mock_test_purchases` MODIFY `student_id` bigint(20) unsigned NULL");
                Schema::table('mock_test_purchases', function (Blueprint $table) {
                    $table->string('customer_name')->nullable()->after('student_id');
                    $table->string('customer_email')->nullable()->after('customer_name');
                    $table->string('customer_mobile', 20)->nullable()->after('customer_email');
                    $table->string('access_token', 64)->nullable()->after('customer_mobile')->index();
                });
            }
        }

        // 2. Update mock_test_attempts
        if (Schema::hasTable('mock_test_attempts')) {
            if (!Schema::hasColumn('mock_test_attempts', 'customer_name')) {
                DB::statement("ALTER TABLE `mock_test_attempts` MODIFY `student_id` bigint(20) unsigned NULL");
                Schema::table('mock_test_attempts', function (Blueprint $table) {
                    $table->string('customer_name')->nullable()->after('student_id');
                    $table->string('customer_email')->nullable()->after('customer_name');
                    $table->string('customer_mobile', 20)->nullable()->after('customer_email');
                    $table->string('access_token', 64)->nullable()->after('customer_mobile')->index();
                });
            }
        }
    }

    public function down(): void
    {
        // Safe down
    }
};
