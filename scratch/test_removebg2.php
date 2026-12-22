<?php
// Inspect brightness distribution of deepak-kumar-signature.png
$src = imagecreatefromstring(file_get_contents(__DIR__ . '/../public/images/deepak-kumar-signature.png'));
$w = imagesx($src);
$h = imagesy($src);

$buckets = [];
for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgb = imagecolorat($src, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        $lum = (int) round(($r + $g + $b) / 3);
        $bucket = (int) (floor($lum / 10) * 10);
        $buckets[$bucket] = ($buckets[$bucket] ?? 0) + 1;
    }
}
ksort($buckets);
echo "Signature luminance buckets:\n";
foreach ($buckets as $b => $cnt) {
    echo "  {$b}-" . ($b + 9) . ": {$cnt}\n";
}

// Local adaptive background removal for signature (handles uneven lighting/shadow across paper!)
$dst = imagecreatetruecolor($w, $h);
imagealphablending($dst, false);
imagesavealpha($dst, true);
$trans = imagecolorallocatealpha($dst, 0, 0, 0, 127);
imagefill($dst, 0, 0, $trans);

// Estimate local background luminance on a 32x32 grid using 80th percentile brightness in each patch
$patchSize = 32;
$gx = (int) ceil($w / $patchSize);
$gy = (int) ceil($h / $patchSize);
$bgGrid = [];
for ($py = 0; $py < $gy; $py++) {
    for ($px = 0; $px < $gx; $px++) {
        $vals = [];
        $x0 = $px * $patchSize; $x1 = min($w, $x0 + $patchSize);
        $y0 = $py * $patchSize; $y1 = min($h, $y0 + $patchSize);
        for ($y = $y0; $y < $y1; $y += 2) {
            for ($x = $x0; $x < $x1; $x += 2) {
                $rgb = imagecolorat($src, $x, $y);
                $r = ($rgb >> 16) & 0xFF; $g = ($rgb >> 8) & 0xFF; $b = $rgb & 0xFF;
                $vals[] = ($r + $g + $b) / 3;
            }
        }
        sort($vals);
        $bgGrid[$py][$px] = $vals[(int) (count($vals) * 0.75)] ?? 160;
    }
}

for ($y = 0; $y < $h; $y++) {
    $py = min($gy - 1, (int) floor($y / $patchSize));
    for ($x = 0; $x < $w; $x++) {
        $px = min($gx - 1, (int) floor($x / $patchSize));
        $localBg = $bgGrid[$py][$px];

        $rgb = imagecolorat($src, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        $lum = ($r + $g + $b) / 3;

        // Distance darker than local paper background
        $diff = $localBg - $lum;
        if ($diff <= 14) {
            // Background paper -> fully transparent
            continue;
        } elseif ($diff < 36) {
            // Anti-aliased ink edge -> dark navy/charcoal ink with smooth alpha
            $strength = ($diff - 14) / 22.0; // 0..1
            $alpha = (int) round((1 - $strength) * 127);
            $col = imagecolorallocatealpha($dst, 15, 23, 42, $alpha);
            imagesetpixel($dst, $x, $y, $col);
        } else {
            // Solid crisp ink
            $col = imagecolorallocatealpha($dst, 15, 23, 42, 0);
            imagesetpixel($dst, $x, $y, $col);
        }
    }
}

imagepng($dst, __DIR__ . '/test_sig_clean.png', 9);
imagedestroy($src);
imagedestroy($dst);

// Also make tech-era-seal.png cleanly transparent
$sealSrc = imagecreatefromstring(file_get_contents(__DIR__ . '/../public/images/tech-era-seal.png'));
$sw = imagesx($sealSrc);
$sh = imagesy($sealSrc);
$sealDst = imagecreatetruecolor($sw, $sh);
imagealphablending($sealDst, false);
imagesavealpha($sealDst, true);
imagefill($sealDst, 0, 0, imagecolorallocatealpha($sealDst, 255, 255, 255, 127));

for ($y = 0; $y < $sh; $y++) {
    for ($x = 0; $x < $sw; $x++) {
        $rgb = imagecolorat($sealSrc, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        $minC = min($r, $g, $b);
        if ($minC >= 225) {
            continue;
        } elseif ($minC >= 180) {
            $alpha = (int) round((($minC - 180) / 45.0) * 127);
            imagecolorallocatealpha($sealDst, $r, $g, $b, $alpha);
            imagesetpixel($sealDst, $x, $y, imagecolorallocatealpha($sealDst, $r, $g, $b, $alpha));
        } else {
            imagesetpixel($sealDst, $x, $y, imagecolorallocatealpha($sealDst, $r, $g, $b, 0));
        }
    }
}
imagepng($sealDst, __DIR__ . '/test_seal_clean.png', 9);
imagedestroy($sealSrc);
imagedestroy($sealDst);
echo "Generated test_sig_clean.png and test_seal_clean.png\n";
