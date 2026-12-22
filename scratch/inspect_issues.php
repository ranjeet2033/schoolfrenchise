<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;
echo "=== DB SETTINGS (address/site/institute) ===\n";
foreach (Setting::all() as $s) {
    if (str_contains($s->key, 'address') || str_contains($s->key, 'office') || str_contains($s->key, 'site') || str_contains($s->key, 'institute')) {
        echo "{$s->key} => {$s->value}\n";
    }
}

echo "\n=== IMAGE CHECKS ===\n";
foreach (['images/deepak-kumar-signature.png', 'images/tech-era-seal.png', 'images/tech-era-logo.png'] as $rel) {
    $path = public_path($rel);
    if (file_exists($path)) {
        $info = getimagesize($path);
        echo "$rel: {$info[0]}x{$info[1]}, mime={$info['mime']}\n";
        if ($info['mime'] === 'image/png') {
            $im = imagecreatefrompng($path);
            $rgba = imagecolorat($im, 0, 0);
            $alpha = ($rgba & 0x7F000000) >> 24;
            $r = ($rgba >> 16) & 0xFF;
            $g = ($rgba >> 8) & 0xFF;
            $b = $rgba & 0xFF;
            echo "  Top-left pixel: rgba($r,$g,$b, alpha=$alpha)\n";
        }
    } else {
        echo "$rel: NOT FOUND\n";
    }
}
