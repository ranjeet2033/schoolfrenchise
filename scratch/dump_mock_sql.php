<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tables = ['mock_tests', 'mock_test_questions', 'mock_test_purchases', 'mock_test_attempts'];
foreach ($tables as $table) {
    try {
        $result = \Illuminate\Support\Facades\DB::select("SHOW CREATE TABLE `{$table}`");
        $prop = "Create Table";
        echo "\n-- TABLE: {$table}\n";
        echo $result[0]->$prop . ";\n";
    } catch (\Exception $e) {
        echo "Error for {$table}: " . $e->getMessage() . "\n";
    }
}
