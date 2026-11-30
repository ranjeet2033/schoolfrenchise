<?php

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\View;

$views = [
    'layouts.app',
    'layouts.student',
    'pages.home',
    'pages.centre-landing',
    'pages.franchise-apply',
    'partials.mock_tests_section',
    'admin.mock_tests.create',
    'admin.mock_tests.edit',
    'student.mock_tests.index',
];

$failed = 0;
$passed = 0;

echo "CHECKING UPDATED VIEWS COMPILATION\n";
echo "==================================\n";

foreach ($views as $view) {
    try {
        if (View::exists($view)) {
            app('blade.compiler')->compile(View::getFinder()->find($view));
            echo "[PASS] $view\n";
            $passed++;
        } else {
            echo "[NOT FOUND] $view\n";
            $failed++;
        }
    } catch (\Throwable $e) {
        echo "[FAIL] $view: " . $e->getMessage() . "\n";
        $failed++;
    }
}

echo "==================================\n";
echo "RESULT: $passed Passed, $failed Failed\n";
