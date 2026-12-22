<?php
foreach (['images/deepak-kumar-signature.png', 'images/tech-era-seal.png', 'images/tech-era-logo.png'] as $rel) {
    $im = imagecreatefromstring(file_get_contents(__DIR__ . '/../public/' . $rel));
    $w = imagesx($im);
    $h = imagesy($im);
    echo "=== $rel ({$w}x{$h}) ===\n";
    foreach ([[5,5], [$w-5, 5], [5, $h-5], [(int)($w/2), (int)($h/2)], [(int)($w/4), (int)($h/4)]] as [$x, $y]) {
        $rgb = imagecolorat($im, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        echo "  ($x,$y): rgb($r,$g,$b)\n";
    }
    imagedestroy($im);
}
