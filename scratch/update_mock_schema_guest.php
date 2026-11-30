<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    // Drop existing foreign key on student_id in mock_test_purchases if needed, make student_id nullable, re-add FK
    echo "1. Checking mock_test_purchases columns...\n";
    if (!Schema::hasColumn('mock_test_purchases', 'customer_name')) {
        DB::statement("ALTER TABLE `mock_test_purchases` MODIFY `student_id` bigint(20) unsigned NULL");
        DB::statement("ALTER TABLE `mock_test_purchases` 
            ADD COLUMN `customer_name` varchar(191) NULL AFTER `student_id`,
            ADD COLUMN `customer_email` varchar(191) NULL AFTER `customer_name`,
            ADD COLUMN `customer_mobile` varchar(20) NULL AFTER `customer_email`,
            ADD COLUMN `access_token` varchar(64) NULL AFTER `customer_mobile`");
        echo "   Updated mock_test_purchases successfully!\n";
    } else {
        echo "   mock_test_purchases already has customer columns.\n";
    }

    echo "2. Checking mock_test_attempts columns...\n";
    if (!Schema::hasColumn('mock_test_attempts', 'customer_name')) {
        DB::statement("ALTER TABLE `mock_test_attempts` MODIFY `student_id` bigint(20) unsigned NULL");
        DB::statement("ALTER TABLE `mock_test_attempts` 
            ADD COLUMN `customer_name` varchar(191) NULL AFTER `student_id`,
            ADD COLUMN `customer_email` varchar(191) NULL AFTER `customer_name`,
            ADD COLUMN `customer_mobile` varchar(20) NULL AFTER `customer_email`,
            ADD COLUMN `access_token` varchar(64) NULL AFTER `customer_mobile`");
        echo "   Updated mock_test_attempts successfully!\n";
    } else {
        echo "   mock_test_attempts already has customer columns.\n";
    }

    echo "DB SCHEMA CHECK COMPLETED!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
