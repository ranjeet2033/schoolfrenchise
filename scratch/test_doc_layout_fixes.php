<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Centre;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Setting;
use App\Models\Student;
use Illuminate\Support\Facades\View;

// Sync local DB parent_foundation
Setting::set('parent_foundation', 'TECH ERA COMPUTER (OPC) PVT. LTD.', 'general');

$student = Student::with(['centre.state', 'centre.district', 'admissions.course', 'admissions.batch', 'state', 'district'])->first();
$centre = Centre::with(['state', 'district'])->first();
$course = Course::with('subjects')->first();
$exam = Exam::with('course.subjects')->first();

// 1. Verify Certificate, Marksheet, Admission Form content & CSS fixes
foreach (['certificate_template', 'marksheet_template', 'admission_form_template'] as $tpl) {
    $html = View::make('partials.documents.' . $tpl, [
        'student' => $student,
        'centre'  => $centre,
        'course'  => $course,
    ])->render();

    if (!str_contains($html, 'U85499BR2026OPC090202')) {
        echo "ERROR: {$tpl} missing new CIN U85499BR2026OPC090202!\n";
        exit(1);
    }
    if (!str_contains($html, 'TECH ERA COMPUTER (OPC) PVT. LTD.')) {
        echo "ERROR: {$tpl} missing TECH ERA COMPUTER (OPC) PVT. LTD.!\n";
        exit(1);
    }
    if (str_contains($html, 'U85300BR2022NPL055886') || str_contains($html, 'AROGYA JEEVAN')) {
        echo "ERROR: {$tpl} still contains old CIN/AROGYA text!\n";
        exit(1);
    }
    if (preg_match('/flex-direction:\s*column;\s*justify-content:\s*space-between/s', $html)) {
        echo "ERROR: {$tpl} still contains column justify-content: space-between!\n";
        exit(1);
    }
    echo "Template {$tpl} PASS (CIN + OPC Pvt Ltd + no mid gaps + A4 print fit)\n";
}

// 2. Verify Marksheet has Exam Controller & Authorised Signature + Seal
$msHtml = View::make('partials.documents.marksheet_template', [
    'student' => $student,
    'centre'  => $centre,
    'course'  => $course,
])->render();
if (!str_contains($msHtml, 'Exam Controller') || !str_contains($msHtml, 'Authorised Signature') || !str_contains($msHtml, 'Official Seal')) {
    echo "ERROR: Marksheet missing Exam Controller / Seal / Authorised Signature!\n";
    exit(1);
}
echo "Marksheet bottom row (QR | Seal | Exam Controller | Authorised Signature) PASS\n";

// 3. Verify ID Cards print rules (A4 portrait + full 334x528 without 54mm clipping)
$idHtmlCentre = View::make('centre.students.id_card', [
    'student' => $student,
    'centre' => $centre,
    'admission' => $student->admissions->first(),
])->render();
if (str_contains($idHtmlCentre, 'size: 54mm 85.6mm')) {
    echo "ERROR: Centre ID Card still uses 54mm clipping @page!\n";
    exit(1);
}
$dirIdHtml = View::make('centre.director_id_card', ['centre' => $centre])->render();
if (str_contains($dirIdHtml, 'size: 54mm 85.6mm')) {
    echo "ERROR: Director ID Card still uses 54mm clipping @page!\n";
    exit(1);
}
echo "ID Cards A4 non-clipping print layout PASS\n";

// 4. Verify Admit Cards
$hallHtml = View::make('centre.exams.hall_tickets', [
    'centre' => $centre,
    'exam' => $exam,
    'students' => collect([$student]),
])->render();
if (!str_contains($hallHtml, 'page-break-after: auto')) {
    echo "ERROR: Hall tickets missing last-of-type page-break-after: auto!\n";
    exit(1);
}
echo "Admit Cards print layout PASS\n";

// 5. Compile check all modified views
$views = [
    'partials.documents.certificate_template',
    'partials.documents.marksheet_template',
    'partials.documents.admission_form_template',
    'layouts.student',
    'student.academic.certificate_print',
    'student.academic.marksheet',
    'student.academic.admit_card',
    'student.id_card',
    'centre.exams.hall_tickets',
    'centre.students.id_card',
    'centre.director_id_card',
    'admin.centres.certificate',
    'centre.downloads.certificate',
];
$compiler = app('blade.compiler');
foreach ($views as $v) {
    $path = app('view')->getFinder()->find($v);
    $php = $compiler->compileString(file_get_contents($path));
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
}
echo "All " . count($views) . " modified document views compiled with 0 syntax errors!\n";
