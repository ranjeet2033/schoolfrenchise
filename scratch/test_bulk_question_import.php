<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MockTest;
use App\Services\MockTestQuestionImportService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\View;

$service = new MockTestQuestionImportService();

echo "=== 1. TEST SAMPLE CSV GENERATION & IMPORT PARSING ===\n";
$csvContent = $service->getSampleCsvContent();
$tmpCsv = sys_get_temp_dir() . '/test_mock_questions_' . time() . '.csv';
file_put_contents($tmpCsv, $csvContent);

$csvUpload = new UploadedFile($tmpCsv, 'sample.csv', 'text/csv', null, true);
$csvResult = $service->parseUploadedFile($csvUpload);
echo "CSV valid questions: " . count($csvResult['questions']) . ", errors: " . count($csvResult['errors']) . "\n";
if (count($csvResult['questions']) !== 3 || !empty($csvResult['errors'])) {
    print_r($csvResult);
    exit(1);
}
echo "CSV Hindi check: " . $csvResult['questions'][1]['question'] . "\n";

echo "\n=== 2. TEST NATIVE XLSX PARSING ===\n";
$tmpXlsx = sys_get_temp_dir() . '/test_mock_questions_' . time() . '.xlsx';
$zip = new ZipArchive();
$zip->open($tmpXlsx, ZipArchive::CREATE | ZipArchive::OVERWRITE);
$zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="xml" ContentType="application/xml"/><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/></Types>');
$zip->addFromString('xl/sharedStrings.xml', '<?xml version="1.0" encoding="UTF-8"?>
<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="14" uniqueCount="14">
  <si><t>question</t></si>
  <si><t>option_a</t></si>
  <si><t>option_b</t></si>
  <si><t>option_c</t></si>
  <si><t>option_d</t></si>
  <si><t>correct_option</t></si>
  <si><t>marks</t></si>
  <si><t>explanation</t></si>
  <si><t>HTML stands for?</t></si>
  <si><t>Hyper Text Markup Language</t></si>
  <si><t>High Text Machine Language</t></si>
  <si><t>Hyper Tabular Markup Language</t></si>
  <si><t>None of these</t></si>
  <si><t>A</t></si>
</sst>');
$zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <sheetData>
    <row r="1">
      <c r="A1" t="s"><v>0</v></c>
      <c r="B1" t="s"><v>1</v></c>
      <c r="C1" t="s"><v>2</v></c>
      <c r="D1" t="s"><v>3</v></c>
      <c r="E1" t="s"><v>4</v></c>
      <c r="F1" t="s"><v>5</v></c>
      <c r="G1" t="s"><v>6</v></c>
      <c r="H1" t="s"><v>7</v></c>
    </row>
    <row r="2">
      <c r="A2" t="s"><v>8</v></c>
      <c r="B2" t="s"><v>9</v></c>
      <c r="C2" t="s"><v>10</v></c>
      <c r="D2" t="s"><v>11</v></c>
      <c r="E2" t="s"><v>12</v></c>
      <c r="F2" t="s"><v>13</v></c>
      <c r="G2"><v>2</v></c>
    </row>
  </sheetData>
</worksheet>');
$zip->close();

$xlsxUpload = new UploadedFile($tmpXlsx, 'questions.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
$xlsxResult = $service->parseUploadedFile($xlsxUpload);
echo "XLSX valid questions: " . count($xlsxResult['questions']) . ", errors: " . count($xlsxResult['errors']) . "\n";
if (count($xlsxResult['questions']) !== 1 || !empty($xlsxResult['errors']) || $xlsxResult['questions'][0]['marks'] !== 2) {
    print_r($xlsxResult);
    exit(1);
}

echo "\n=== 3. TEST COPY-PASTE TEXT PARSING ===\n";
$rawText = <<<TXT
1. What is the brain of a computer?
A) Monitor
B) CPU
C) Mouse
D) Keyboard
Answer: B
Marks: 2
Explanation: CPU executes all instructions.

Q2: भारत की राजधानी क्या है?
a. मुंबई
b. कोलकाता
c. नई दिल्ली
d. चेन्नई
Ans: C
TXT;

$textResult = $service->parsePastedText($rawText);
echo "Text valid questions: " . count($textResult['questions']) . ", errors: " . count($textResult['errors']) . "\n";
if (count($textResult['questions']) !== 2 || !empty($textResult['errors'])) {
    print_r($textResult);
    exit(1);
}

echo "\n=== 4. TEST VALIDATION ERRORS DETECTION ===\n";
$badText = <<<TXT
1. Broken question
A) Opt1
B) Opt2
C) Opt3
D) Opt4
Answer: Z
TXT;
$badResult = $service->parsePastedText($badText);
echo "Bad input errors detected: " . count($badResult['errors']) . " (" . ($badResult['errors'][0] ?? '') . ")\n";
if (empty($badResult['errors'])) {
    echo "ERROR: Expected validation error for invalid option Z!\n";
    exit(1);
}

echo "\n=== 5. TEST DB TRANSACTIONAL IMPORT (APPEND + REPLACE) & CLEANUP ===\n";
$tempTest = MockTest::create([
    'title'              => 'TEMP BULK IMPORT TEST',
    'duration_minutes'   => 15,
    'total_marks'        => 0,
    'passing_percentage' => 40,
    'price'              => 0,
    'status'             => false,
]);

try {
    $importedCsv = $service->importIntoMockTest($tempTest, $csvResult['questions'], false);
    $importedAppend = $service->importIntoMockTest($tempTest, $textResult['questions'], false);
    $tempTest->refresh();
    echo "After CSV (3) + Text Append (2): count=" . $tempTest->questions()->count() . ", total_marks={$tempTest->total_marks}\n";
    if ($tempTest->questions()->count() !== 5 || (int) $tempTest->total_marks !== 6) {
        echo "ERROR: Append count/marks mismatch!\n";
        exit(1);
    }

    $importedReplace = $service->importIntoMockTest($tempTest, $xlsxResult['questions'], true);
    $tempTest->refresh();
    echo "After Replace (1 question, 2 marks): count=" . $tempTest->questions()->count() . ", total_marks={$tempTest->total_marks}\n";
    if ($tempTest->questions()->count() !== 1 || (int) $tempTest->total_marks !== 2) {
        echo "ERROR: Replace count/marks mismatch!\n";
        exit(1);
    }

    // View rendering check
    $html = View::make('admin.mock_tests.questions', ['mockTest' => $tempTest->load(['course', 'questions', 'parent'])])->render();
    echo "Admin Questions view rendered OK (bytes: " . strlen($html) . ")\n";
} finally {
    $tempTest->delete();
    @unlink($tmpCsv);
    @unlink($tmpXlsx);
}

echo "\nALL BULK IMPORT TESTS PASSED!\n";
