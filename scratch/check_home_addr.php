<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Clean up any leftover test order 9
$o9 = App\Models\DigitalOrder::find(9);
if ($o9) {
    $o9->accesses()->delete();
    $o9->items()->delete();
    $o9->delete();
    echo "Cleaned up test order 9\n";
}

$html = (new App\Http\Controllers\PublicController())->home()->render();
foreach (explode("\n", $html) as $i => $line) {
    if (stripos($line, 'Sasbahana') !== false) {
        echo ($i + 1) . ': ' . trim($line) . "\n";
    }
}
