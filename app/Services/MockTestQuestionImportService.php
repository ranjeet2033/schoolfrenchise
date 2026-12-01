<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\MockTest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class MockTestQuestionImportService
{
    /**
     * Header aliases accepted in CSV / XLSX files.
     */
    private const HEADER_ALIASES = [
        'question'       => ['question', 'question_text', 'q', 'prashn', 'ques'],
        'option_a'       => ['option_a', 'opt_a', 'a', 'option1', 'option_1'],
        'option_b'       => ['option_b', 'opt_b', 'b', 'option2', 'option_2'],
        'option_c'       => ['option_c', 'opt_c', 'c', 'option3', 'option_3'],
        'option_d'       => ['option_d', 'opt_d', 'd', 'option4', 'option_4'],
        'correct_option' => ['correct_option', 'correct_answer', 'correct', 'answer', 'ans', 'right_answer'],
        'marks'          => ['marks', 'mark', 'score', 'points'],
        'explanation'    => ['explanation', 'exp', 'solution', 'desc', 'reason'],
    ];

    /**
     * Parse an uploaded CSV or XLSX file into validated question rows.
     *
     * @return array{questions: array<int, array<string, mixed>>, errors: array<int, string>}
     */
    public function parseUploadedFile(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        if (!$path || !is_readable($path)) {
            throw new RuntimeException('Uploaded file could not be read.');
        }

        $rawRows = match ($ext) {
            'csv', 'txt' => $this->readCsvRows($path),
            'xlsx'       => $this->readXlsxRows($path),
            default      => throw new RuntimeException('Unsupported file type. Please upload a .csv or .xlsx file.'),
        };

        return $this->normalizeTabularRows($rawRows);
    }

    /**
     * Parse pasted MCQ text (ChatGPT / Word format) into validated question rows.
     *
     * @return array{questions: array<int, array<string, mixed>>, errors: array<int, string>}
     */
    public function parsePastedText(string $rawText): array
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", $rawText);
        $lines = explode("\n", $normalized);

        $blocks = [];
        $current = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                if (!empty($current)) {
                    $blocks[] = $current;
                    $current = [];
                }
                continue;
            }

            // Start a new block automatically if a new question prefix appears after answer/options
            if (
                !empty($current)
                && $this->hasOptionPrefix($current)
                && preg_match('/^(?:Q\s*\d*\s*[:.\-\)]|\d+\s*[:.\)])\s+/iu', $trimmed)
            ) {
                $blocks[] = $current;
                $current = [];
            }

            $current[] = $trimmed;
        }

        if (!empty($current)) {
            $blocks[] = $current;
        }

        $questions = [];
        $errors = [];

        foreach ($blocks as $idx => $blockLines) {
            $blockNum = $idx + 1;
            $parsed = $this->parseSingleTextBlock($blockLines);
            $rowErrors = $this->validateQuestionItem($parsed, "Block #{$blockNum}");

            if (!empty($rowErrors)) {
                $errors = array_merge($errors, $rowErrors);
            } else {
                $questions[] = $parsed;
            }
        }

        if (empty($blocks)) {
            $errors[] = 'No questions found in the pasted text.';
        }

        return [
            'questions' => $questions,
            'errors'    => $errors,
        ];
    }

    /**
     * Import validated questions into a MockTest inside a transaction.
     */
    public function importIntoMockTest(MockTest $mockTest, array $questions, bool $replaceExisting = false): int
    {
        if (empty($questions)) {
            return 0;
        }

        return DB::transaction(function () use ($mockTest, $questions, $replaceExisting) {
            if ($replaceExisting) {
                $mockTest->questions()->delete();
                $nextOrder = 1;
            } else {
                $nextOrder = (int) $mockTest->questions()->max('sort_order') + 1;
            }

            $now = now();
            $insertPayload = [];

            foreach ($questions as $q) {
                $insertPayload[] = [
                    'mock_test_id'   => $mockTest->id,
                    'question'       => $q['question'],
                    'option_a'       => $q['option_a'],
                    'option_b'       => $q['option_b'],
                    'option_c'       => $q['option_c'],
                    'option_d'       => $q['option_d'],
                    'correct_option' => $q['correct_option'],
                    'marks'          => $q['marks'],
                    'explanation'    => $q['explanation'],
                    'sort_order'     => $nextOrder++,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];
            }

            $mockTest->questions()->insert($insertPayload);

            $mockTest->update([
                'total_marks' => (int) $mockTest->questions()->sum('marks'),
            ]);

            AuditLog::record('mock_test_questions_bulk_imported', $mockTest, null, [
                'imported_count' => count($insertPayload),
                'replaced'       => $replaceExisting,
                'total_marks'    => $mockTest->total_marks,
            ]);

            return count($insertPayload);
        });
    }

    /**
     * Generate UTF-8 CSV sample template content (with Excel BOM).
     */
    public function getSampleCsvContent(): string
    {
        $handle = fopen('php://temp', 'r+');
        // UTF-8 BOM for proper Hindi/Unicode display in Microsoft Excel
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'question',
            'option_a',
            'option_b',
            'option_c',
            'option_d',
            'correct_option',
            'marks',
            'explanation',
        ]);

        fputcsv($handle, [
            'What does CPU stand for?',
            'Central Power Unit',
            'Central Processing Unit',
            'Computer Personal Unit',
            'Control Processing Unit',
            'B',
            '1',
            'CPU stands for Central Processing Unit and is the brain of the computer.',
        ]);

        fputcsv($handle, [
            'कंप्यूटर में RAM किस प्रकार की मेमोरी है?',
            'स्थायी मेमोरी (Non-Volatile)',
            'अस्थायी मेमोरी (Volatile)',
            'सेकेंडरी स्टोरेज',
            'ऑप्टिकल मेमोरी',
            'B',
            '1',
            'RAM (Random Access Memory) एक अस्थायी (Volatile) मेमोरी है।',
        ]);

        fputcsv($handle, [
            'Which shortcut key is used to copy selected text in Windows?',
            'Ctrl + X',
            'Ctrl + V',
            'Ctrl + C',
            'Ctrl + Z',
            'C',
            '1',
            'Ctrl + C copies the selected item to the clipboard.',
        ]);

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return (string) $content;
    }

    /**
     * Read CSV rows safely with UTF-8 normalization and delimiter auto-detection.
     *
     * @return array<int, array<int, string>>
     */
    private function readCsvRows(string $filePath): array
    {
        $rawContent = file_get_contents($filePath);
        if ($rawContent === false || trim($rawContent) === '') {
            return [];
        }

        // Strip UTF-8 / UTF-16 BOM and convert non-UTF-8 files (e.g., Windows-1252) to UTF-8
        if (str_starts_with($rawContent, "\xEF\xBB\xBF")) {
            $rawContent = substr($rawContent, 3);
        } elseif (str_starts_with($rawContent, "\xFF\xFE") || str_starts_with($rawContent, "\xFE\xFF")) {
            $rawContent = mb_convert_encoding($rawContent, 'UTF-8', 'UTF-16');
        } elseif (!mb_check_encoding($rawContent, 'UTF-8')) {
            $rawContent = mb_convert_encoding($rawContent, 'UTF-8', 'Windows-1252');
        }

        $firstLine = strtok($rawContent, "\r\n") ?: '';
        $delimiter = $this->detectCsvDelimiter($firstLine);

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $rawContent);
        rewind($handle);

        $rows = [];
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if ($row === [null] || $this->isRowEmpty($row)) {
                continue;
            }
            $rows[] = array_map(static fn ($cell) => trim((string) $cell), $row);
        }
        fclose($handle);

        return $rows;
    }

    /**
     * Native PHP XLSX reader using ZipArchive + SimpleXML (zero external packages needed).
     *
     * @return array<int, array<int, string>>
     */
    private function readXlsxRows(string $filePath): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('ZipArchive extension is not enabled on this server. Please upload a .csv file instead.');
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new RuntimeException('Unable to open the uploaded .xlsx file. Please verify it is a valid Excel workbook.');
        }

        try {
            $sharedStrings = [];
            $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($sharedXml !== false) {
                $sst = @simplexml_load_string($sharedXml);
                if ($sst instanceof SimpleXMLElement) {
                    foreach ($sst->si as $si) {
                        if (isset($si->t)) {
                            $sharedStrings[] = (string) $si->t;
                        } elseif (isset($si->r)) {
                            $text = '';
                            foreach ($si->r as $run) {
                                $text .= (string) ($run->t ?? '');
                            }
                            $sharedStrings[] = $text;
                        } else {
                            $sharedStrings[] = '';
                        }
                    }
                }
            }

            $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($sheetXml === false) {
                // Fallback: pick first worksheet found in xl/worksheets/
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $name = $zip->getNameIndex($i);
                    if (is_string($name) && preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                        $sheetXml = $zip->getFromName($name);
                        break;
                    }
                }
            }

            if ($sheetXml === false) {
                throw new RuntimeException('No worksheet data found inside the Excel file.');
            }

            $sheet = @simplexml_load_string($sheetXml);
            if (!$sheet instanceof SimpleXMLElement || !isset($sheet->sheetData->row)) {
                return [];
            }

            $rows = [];
            foreach ($sheet->sheetData->row as $xmlRow) {
                $rowCells = [];
                $fallbackCol = 0;

                foreach ($xmlRow->c as $cell) {
                    $ref = (string) ($cell['r'] ?? '');
                    $colIdx = $ref !== '' ? $this->columnLettersToIndex($ref) : $fallbackCol;
                    $fallbackCol = $colIdx + 1;

                    $type = (string) ($cell['t'] ?? '');
                    $value = '';

                    if ($type === 's') {
                        $strIdx = (int) ($cell->v ?? -1);
                        $value = $sharedStrings[$strIdx] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $value = (string) ($cell->is->t ?? '');
                    } else {
                        $value = (string) ($cell->v ?? '');
                    }

                    $rowCells[$colIdx] = trim($value);
                }

                if (!empty($rowCells)) {
                    $maxIdx = max(array_keys($rowCells));
                    $denseRow = [];
                    for ($c = 0; $c <= $maxIdx; $c++) {
                        $denseRow[] = $rowCells[$c] ?? '';
                    }
                    if (!$this->isRowEmpty($denseRow)) {
                        $rows[] = $denseRow;
                    }
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    /**
     * Map tabular rows with header detection into normalized question payloads.
     *
     * @return array{questions: array<int, array<string, mixed>>, errors: array<int, string>}
     */
    private function normalizeTabularRows(array $rows): array
    {
        if (empty($rows)) {
            return [
                'questions' => [],
                'errors'    => ['The uploaded file is empty. Please add at least one question row.'],
            ];
        }

        $headerRow = $rows[0];
        $columnMap = $this->mapHeaderColumns($headerRow);

        $requiredCols = ['question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option'];
        $missingCols = array_diff($requiredCols, array_keys($columnMap));

        if (!empty($missingCols)) {
            return [
                'questions' => [],
                'errors'    => [
                    'Invalid column headers. Missing required columns: ' . implode(', ', $missingCols)
                    . '. Please download and follow the Sample CSV Template.',
                ],
            ];
        }

        $questions = [];
        $errors = [];

        foreach (array_slice($rows, 1) as $offset => $row) {
            $rowNumber = $offset + 2; // 1-indexed spreadsheet row number (row 1 is header)

            $item = [
                'question'       => trim((string) ($row[$columnMap['question']] ?? '')),
                'option_a'       => trim((string) ($row[$columnMap['option_a']] ?? '')),
                'option_b'       => trim((string) ($row[$columnMap['option_b']] ?? '')),
                'option_c'       => trim((string) ($row[$columnMap['option_c']] ?? '')),
                'option_d'       => trim((string) ($row[$columnMap['option_d']] ?? '')),
                'correct_option' => $this->normalizeCorrectOption((string) ($row[$columnMap['correct_option']] ?? '')),
                'marks'          => $this->normalizeMarks($columnMap['marks'] ?? null, $row),
                'explanation'    => isset($columnMap['explanation']) ? (trim((string) ($row[$columnMap['explanation']] ?? '')) ?: null) : null,
            ];

            $rowErrors = $this->validateQuestionItem($item, "Row {$rowNumber}");
            if (!empty($rowErrors)) {
                $errors = array_merge($errors, $rowErrors);
            } else {
                $questions[] = $item;
            }
        }

        if (empty($questions) && empty($errors)) {
            $errors[] = 'No question rows found below the header row.';
        }

        return [
            'questions' => $questions,
            'errors'    => $errors,
        ];
    }

    /**
     * Parse one MCQ text block into structured fields.
     */
    private function parseSingleTextBlock(array $lines): array
    {
        $questionLines = [];
        $options = ['A' => '', 'B' => '', 'C' => '', 'D' => ''];
        $correctOption = null;
        $marks = 1;
        $explanation = null;
        $seenFirstOption = false;

        foreach ($lines as $line) {
            if (preg_match('/^(?:Correct\s*(?:Option|Answer)?|Answer|Ans|उत्तर)\s*[:.\-\s]+\s*(.+)$/iu', $line, $m)) {
                $correctOption = $this->normalizeCorrectOption($m[1]);
                continue;
            }

            if (preg_match('/^(?:Marks?|Points?|Score)\s*[:.\-\s]+\s*(\d+)/iu', $line, $m)) {
                $marks = max(1, min(100, (int) $m[1]));
                continue;
            }

            if (preg_match('/^(?:Explanation|Exp|Solution|Reason|व्याख्या)\s*[:.\-\s]+\s*(.+)$/iu', $line, $m)) {
                $explanation = trim($m[1]);
                continue;
            }

            if (preg_match('/^\(?([A-Da-d])\)?\s*[:.\)]\s+(.+)$/u', $line, $m) || preg_match('/^Option\s+([A-Da-d])\s*[:.\-\)]\s+(.+)$/iu', $line, $m)) {
                $letter = strtoupper($m[1]);
                $options[$letter] = trim($m[2]);
                $seenFirstOption = true;
                continue;
            }

            if (!$seenFirstOption) {
                $cleanedQ = preg_replace('/^(?:Q\s*\d*\s*[:.\-\)]|\d+\s*[:.\)])\s+/iu', '', $line);
                $questionLines[] = trim((string) $cleanedQ);
            }
        }

        return [
            'question'       => trim(implode(' ', $questionLines)),
            'option_a'       => $options['A'],
            'option_b'       => $options['B'],
            'option_c'       => $options['C'],
            'option_d'       => $options['D'],
            'correct_option' => $correctOption,
            'marks'          => $marks,
            'explanation'    => $explanation,
        ];
    }

    private function hasOptionPrefix(array $lines): bool
    {
        foreach ($lines as $line) {
            if (preg_match('/^(?:\(?[A-Da-d]\)?\s*[:.\)]|Correct|Answer|Ans)/iu', $line)) {
                return true;
            }
        }
        return false;
    }

    private function validateQuestionItem(array $item, string $label): array
    {
        $errors = [];

        if ($item['question'] === '') {
            $errors[] = "{$label}: Question text is required.";
        }
        foreach (['option_a' => 'Option A', 'option_b' => 'Option B', 'option_c' => 'Option C', 'option_d' => 'Option D'] as $field => $title) {
            if ($item[$field] === '') {
                $errors[] = "{$label}: {$title} is required.";
            }
        }
        if (!in_array($item['correct_option'], ['A', 'B', 'C', 'D'], true)) {
            $errors[] = "{$label}: Correct option must be A, B, C, or D.";
        }

        return $errors;
    }

    private function mapHeaderColumns(array $headerRow): array
    {
        $map = [];
        foreach ($headerRow as $colIdx => $rawHeader) {
            $normalized = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', $rawHeader), '_'));
            foreach (self::HEADER_ALIASES as $canonical => $aliases) {
                if (in_array($normalized, $aliases, true) && !isset($map[$canonical])) {
                    $map[$canonical] = $colIdx;
                    break;
                }
            }
        }
        return $map;
    }

    private function normalizeCorrectOption(string $raw): ?string
    {
        $val = strtoupper(trim($raw));
        // Support "Option A", "(B)", "Ans: C", "1/2/3/4"
        $val = preg_replace('/^(?:OPTION|OPT)\s*/i', '', $val);
        $val = trim((string) $val, "()[] .:\t\n\r");

        return match ($val) {
            'A', '1' => 'A',
            'B', '2' => 'B',
            'C', '3' => 'C',
            'D', '4' => 'D',
            default  => null,
        };
    }

    private function normalizeMarks(?int $colIdx, array $row): int
    {
        if ($colIdx === null || !isset($row[$colIdx]) || trim((string) $row[$colIdx]) === '') {
            return 1;
        }
        $marks = (int) $row[$colIdx];
        return max(1, min(100, $marks));
    }

    private function detectCsvDelimiter(string $firstLine): string
    {
        $delimiters = [',', ';', "\t"];
        $best = ',';
        $maxCount = 0;

        foreach ($delimiters as $d) {
            $count = substr_count($firstLine, $d);
            if ($count > $maxCount) {
                $maxCount = $count;
                $best = $d;
            }
        }

        return $best;
    }

    private function columnLettersToIndex(string $cellRef): int
    {
        $letters = preg_replace('/[^A-Z]/i', '', strtoupper($cellRef));
        $index = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return max(0, $index - 1);
    }

    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }
        return true;
    }
}
