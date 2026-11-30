<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$tables = ['mock_tests', 'mock_test_questions', 'mock_test_purchases', 'mock_test_attempts'];
foreach ($tables as $t) {
    $res = DB::select("SHOW CREATE TABLE {$t}");
    echo "-- ====================\n";
    echo "-- Table: {$t}\n";
    echo "-- ====================\n";
    echo $res[0]->{'Create Table'} . ";\n\n";
}
