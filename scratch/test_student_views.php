<?php

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\View;

$views = [
    'layouts.student',
    'student.dashboard',
    'student.course',
    'student.profile',
    'student.id_card',
    'student.schedule',
    'student.attendance',
    'student.change_password',
    'student.admission_form',
    'student.academic.exams',
    'student.academic.results',
    'student.academic.certificates',
    'student.academic.materials',
    'student.fees.index',
    'student.fees.pay',
    'student.fees.history',
    'student.fees.receipt',
    'student.notifications.index',
    'student.support.index',
    'student.mock_tests.index',
    'student.mock_tests.show',
    'student.mock_tests.quiz',
    'student.mock_tests.result',
    'partials.documents.admission_form_template',
    'partials.documents.marksheet_template',
    'partials.documents.certificate_template',
];

$failed = 0;
$passed = 0;

echo "CHECKING STUDENT BLADE VIEWS COMPILATION\n";
echo "========================================\n";

foreach ($views as $view) {
    try {
        if (View::exists($view)) {
            // Compile view to check for Blade syntax errors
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

echo "========================================\n";
echo "RESULT: $passed Passed, $failed Failed\n";
