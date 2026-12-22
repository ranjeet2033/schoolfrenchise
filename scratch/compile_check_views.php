<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$views = [
    'pages.store.index',
    'pages.store.show',
    'pages.store.confirmation',
    'pages.store.my_purchases',
    'pages.store.watch_video',
    'pages.home',
    'pages.centre-landing',
    'partials.documents.watermark',
    'partials.documents.certificate_template',
    'partials.documents.marksheet_template',
    'partials.documents.admission_form_template',
    'centre.exams.hall_tickets',
    'student.academic.admit_card',
    'admin.centres.certificate',
    'centre.downloads.certificate',
    'centre.students.id_card',
    'student.id_card',
    'centre.director_id_card',
    'admin.fees.receipt',
    'centre.fees.receipt',
    'student.fees.receipt',
    'pages.payment-receipt',
    'pages.admission-acknowledgement',
];

$compiler = app('blade.compiler');
foreach ($views as $v) {
    $path = app('view')->getFinder()->find($v);
    $php = $compiler->compileString(file_get_contents($path));
    // Syntax check compiled PHP
    $tmp = tempnam(sys_get_temp_dir(), 'bld_');
    file_put_contents($tmp, $php);
    $out = [];
    $code = 0;
    exec('php -l ' . escapeshellarg($tmp) . ' 2>&1', $out, $code);
    @unlink($tmp);
    if ($code !== 0) {
        echo "COMPILE ERROR in {$v}: " . implode("\n", $out) . "\n";
        exit(1);
    }
    echo "Compiled OK: {$v}\n";
}
echo "All " . count($views) . " modified views compiled with zero PHP syntax errors!\n";
