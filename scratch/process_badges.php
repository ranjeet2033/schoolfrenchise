<?php

$sources = [
    'iso'           => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899576838_59ec8c30.jpg',
    'iaf'           => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899578812_d5365c5e.jpg',
    'digital_india' => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899581415_498da1be.jpg',
    'skill_india'   => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899615889_5af59821.jpg',
    'msme'          => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899628111_a9941b17.jpg',
    'startup_india' => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899656810_ba7bfa83.jpg',
    'niti_aayog'    => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899669984_3cf6e8f5.jpg',
    'mca'           => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899683668_4afddcff.jpg',
];

$outDir = __DIR__ . '/../public/images/badges';

function cropTransparentAndSave($dst, string $destPath): array {
    $w = imagesx($dst);
    $h = imagesy($dst);

    $minX = $w; $minY = $h; $maxX = -1; $maxY = -1;
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgba = imagecolorat($dst, $x, $y);
            $alpha = ($rgba >> 24) & 0x7F;
            if ($alpha < 120) {
                if ($x < $minX) $minX = $x;
                if ($x > $maxX) $maxX = $x;
                if ($y < $minY) $minY = $y;
                if ($y > $maxY) $maxY = $y;
            }
        }
    }

    if ($maxX < $minX || $maxY < $minY) {
        imagepng($dst, $destPath, 9);
        return [$w, $h];
    }

    $pad = 4;
    $minX = max(0, $minX - $pad);
    $minY = max(0, $minY - $pad);
    $maxX = min($w - 1, $maxX + $pad);
    $maxY = min($h - 1, $maxY + $pad);

    $cw = $maxX - $minX + 1;
    $ch = $maxY - $minY + 1;
    $cropped = imagecreatetruecolor($cw, $ch);
    imagealphablending($cropped, false);
    imagesavealpha($cropped, true);
    imagefill($cropped, 0, 0, imagecolorallocatealpha($cropped, 0, 0, 0, 127));
    imagecopy($cropped, $dst, 0, 0, $minX, $minY, $cw, $ch);

    imagepng($cropped, $destPath, 9);
    imagedestroy($cropped);
    return [$cw, $ch];
}

function removeWhiteGlobal($srcPath, $destPath, $whiteThresh = 230, $edgeThresh = 195): array {
    $src = imagecreatefromstring(file_get_contents($srcPath));
    $w = imagesx($src); $h = imagesy($src);
    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 255, 255, 255, 127));

    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgb = imagecolorat($src, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            $minC = min($r, $g, $b);

            if ($minC >= $whiteThresh) {
                continue;
            } elseif ($minC >= $edgeThresh) {
                $alpha = (int) round((($minC - $edgeThresh) / ($whiteThresh - $edgeThresh)) * 127);
                imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $r, $g, $b, min(127, max(0, $alpha))));
            } else {
                imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $r, $g, $b, 0));
            }
        }
    }
    $dims = cropTransparentAndSave($dst, $destPath);
    imagedestroy($src);
    imagedestroy($dst);
    return $dims;
}

function removeWhiteFloodFill($srcPath, $destPath, $whiteThresh = 228): array {
    $src = imagecreatefromstring(file_get_contents($srcPath));
    $w = imagesx($src); $h = imagesy($src);

    $bgMask = array_fill(0, $w * $h, false);
    $queue = new SplQueue();

    $isLight = function(int $x, int $y) use ($src, $whiteThresh): bool {
        $rgb = imagecolorat($src, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        return min($r, $g, $b) >= $whiteThresh;
    };

    for ($x = 0; $x < $w; $x++) {
        foreach ([0, $h - 1] as $y) {
            $idx = $y * $w + $x;
            if (!$bgMask[$idx] && $isLight($x, $y)) {
                $bgMask[$idx] = true;
                $queue->enqueue([$x, $y]);
            }
        }
    }
    for ($y = 0; $y < $h; $y++) {
        foreach ([0, $w - 1] as $x) {
            $idx = $y * $w + $x;
            if (!$bgMask[$idx] && $isLight($x, $y)) {
                $bgMask[$idx] = true;
                $queue->enqueue([$x, $y]);
            }
        }
    }

    while (!$queue->isEmpty()) {
        [$cx, $cy] = $queue->dequeue();
        foreach ([[1,0],[-1,0],[0,1],[0,-1]] as [$dx, $dy]) {
            $nx = $cx + $dx; $ny = $cy + $dy;
            if ($nx >= 0 && $nx < $w && $ny >= 0 && $ny < $h) {
                $nIdx = $ny * $w + $nx;
                if (!$bgMask[$nIdx] && $isLight($nx, $ny)) {
                    $bgMask[$nIdx] = true;
                    $queue->enqueue([$nx, $ny]);
                }
            }
        }
    }

    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 255, 255, 255, 127));

    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $idx = $y * $w + $x;
            if ($bgMask[$idx]) {
                continue;
            }
            $rgb = imagecolorat($src, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            $minC = min($r, $g, $b);

            // Soften 1px fringe bordering transparent background
            $touchesBg = false;
            foreach ([[1,0],[-1,0],[0,1],[0,-1]] as [$dx, $dy]) {
                $nx = $x + $dx; $ny = $y + $dy;
                if ($nx >= 0 && $nx < $w && $ny >= 0 && $ny < $h && $bgMask[$ny * $w + $nx]) {
                    $touchesBg = true;
                    break;
                }
            }
            $alpha = 0;
            if ($touchesBg && $minC >= 180) {
                $alpha = (int) round((($minC - 180) / ($whiteThresh - 180)) * 100);
            }
            imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $r, $g, $b, min(127, max(0, $alpha))));
        }
    }

    $dims = cropTransparentAndSave($dst, $destPath);
    imagedestroy($src);
    imagedestroy($dst);
    return $dims;
}

function processMcaBlackBg($srcPath, $destPath): array {
    $src = imagecreatefromstring(file_get_contents($srcPath));
    $w = imagesx($src); $h = imagesy($src);

    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));

    // Notice on MCA image: left emblem (x < 330) is white on black; right has dark blue squares with white M, C, A and navy text on black
    // Remove pure/near-black pixels (maxC <= 18) across the image, and invert the white Ashoka emblem (x < 330) to dark navy (12, 34, 68) so it shines clearly on white certificates!
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            $rgb = imagecolorat($src, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            $maxC = max($r, $g, $b);

            if ($maxC <= 16) {
                continue;
            }

            if ($x < 335) {
                // Ashoka emblem: strength based on brightness
                $lum = ($r + $g + $b) / 3.0;
                $strength = min(1.0, max(0.0, ($lum - 16) / 180.0));
                $alpha = (int) round((1.0 - $strength) * 127);
                imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, 15, 35, 70, $alpha));
            } else {
                // Text & MCA squares: keep original rich colors, soften dark edges
                $alpha = $maxC < 45 ? (int) round(((45 - $maxC) / 29.0) * 100) : 0;
                imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $r, $g, $b, min(127, max(0, $alpha))));
            }
        }
    }

    $dims = cropTransparentAndSave($dst, $destPath);
    imagedestroy($src);
    imagedestroy($dst);
    return $dims;
}

$results = [];
$results['iso']           = removeWhiteFloodFill($sources['iso'], "$outDir/iso.png");
$results['iaf']           = removeWhiteFloodFill($sources['iaf'], "$outDir/iaf.png");
$results['skill_india']   = removeWhiteFloodFill($sources['skill_india'], "$outDir/skill-india.png");
$results['digital_india'] = removeWhiteGlobal($sources['digital_india'], "$outDir/digital-india.png");
$results['msme']          = removeWhiteGlobal($sources['msme'], "$outDir/msme.png");
$results['startup_india'] = removeWhiteGlobal($sources['startup_india'], "$outDir/startup-india.png");
$results['niti_aayog']    = removeWhiteGlobal($sources['niti_aayog'], "$outDir/niti-aayog.png");
$results['mca']           = processMcaBlackBg($sources['mca'], "$outDir/mca.png");

foreach ($results as $k => [$cw, $ch]) {
    echo "{$k}: saved {$cw}x{$ch} transparent PNG\n";
}
