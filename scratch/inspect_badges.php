<?php
$files = [
    'iso'           => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899576838_59ec8c30.jpg',
    'iaf'           => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899578812_d5365c5e.jpg',
    'digital_india' => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899581415_498da1be.jpg',
    'skill_india'   => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899615889_5af59821.jpg',
    'msme'          => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899628111_a9941b17.jpg',
    'startup_india' => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899656810_ba7bfa83.jpg',
    'niti_aayog'    => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899669984_3cf6e8f5.jpg',
    'mca'           => 'C:/Users/Foundida/.gemini/antigravity/brain/5a79261e-b48b-4589-a5bc-f0f320936dbd/.user_uploaded/media_1797899683668_4afddcff.jpg',
];

foreach ($files as $key => $path) {
    $info = getimagesize($path);
    $im = imagecreatefromstring(file_get_contents($path));
    $w = imagesx($im); $h = imagesy($im);
    $rgb0 = imagecolorat($im, 0, 0);
    $r = ($rgb0 >> 16) & 0xFF; $g = ($rgb0 >> 8) & 0xFF; $b = $rgb0 & 0xFF;
    echo "{$key}: {$w}x{$h}, mime={$info['mime']}, corner0=rgb($r,$g,$b)\n";
    imagedestroy($im);
}
