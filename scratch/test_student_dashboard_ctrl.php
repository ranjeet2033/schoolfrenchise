<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$student = \App\Models\Student::first();
if (!$student) {
    echo "No student found.\n";
    exit(0);
}

$user = $student->user;
if (!$user) {
    echo "Student has no user.\n";
    exit(0);
}

\Illuminate\Support\Facades\Auth::login($user);

$ctrl = app(\App\Http\Controllers\Student\StudentPortalController::class);
$view = $ctrl->dashboard();
echo "Student Dashboard Rendered: " . strlen($view->render()) . " bytes!\n";
