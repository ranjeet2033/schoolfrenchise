<?php
function removeWhiteBgToPng($srcPath, $destPath, $threshold = 235) {
    $data = file_get_contents($srcPath);
    $src = imagecreatefromstring($data);
    $w = imagesx($src);
    $h = imagesy($src);

    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
    imagefill($dst, 0, 0, $transparent);

    $opaqueCount = 0;
    $transCount = 0;

    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgb = imagecolorat($src, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            // Perceived brightness
            $lum = ($r + $g + $b) / 3;
            $minChannel = min($r, $g, $b);

            if ($minChannel >= $threshold) {
                // Pure white / near-white -> fully transparent
                $transCount++;
                continue;
            } elseif ($minChannel >= 200) {
                // Smooth anti-aliased edge transparency
                $ratio = ($minChannel - 200) / ($threshold - 200);
                $alpha = (int) min(127, max(0, round($ratio * 127)));
                $col = imagecolorallocatealpha($dst, $r, $g, $b, $alpha);
                imagesetpixel($dst, $x, $y, $col);
                $opaqueCount++;
            } else {
                $col = imagecolorallocatealpha($dst, $r, $g, $b, 0);
                imagesetpixel($dst, $x, $y, $col);
                $opaqueCount++;
            }
        }
    }

    imagepng($dst, $destPath, 9);
    imagedestroy($src);
    imagedestroy($dst);
    return [$w, $h, $opaqueCount, $transCount];
}

$sigRes = removeWhiteBgToPng(
    __DIR__ . '/../public/images/deepak-kumar-signature.png',
    __DIR__ . '/test_sig_transparent.png',
    235
);
echo "Signature converted: {$sigRes[0]}x{$sigRes[1]}, ink_pixels={$sigRes[2]}, transparent_pixels={$sigRes[3]}\n";
