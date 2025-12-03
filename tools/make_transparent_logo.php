<?php
// Simple PHP script to convert a logo with black background into a PNG with transparent background.
// Usage: visit this script in your browser (e.g. http://localhost/mentawai-branding/tools/make_transparent_logo.php)
// Requirements: PHP with GD extension enabled.

ini_set('display_errors', 1);
error_reporting(E_ALL);

$srcPath = __DIR__ . '/../assets/img/logo2.PNG';
$outPath = __DIR__ . '/../assets/img/logo2_transparent.png';

if (!extension_loaded('gd')) {
    echo "GD extension is not enabled. Enable GD in php.ini and try again.";
    exit;
}

if (!file_exists($srcPath)) {
    echo "Source image not found: $srcPath";
    exit;
}

$data = file_get_contents($srcPath);
$src = @imagecreatefromstring($data);
if (!$src) {
    echo "Failed to read source image or unsupported format.";
    exit;
}

$w = imagesx($src);
$h = imagesy($src);

$dst = imagecreatetruecolor($w, $h);
// Preserve alpha
imagealphablending($dst, false);
imagesavealpha($dst, true);
$transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
imagefilledrectangle($dst, 0, 0, $w, $h, $transparent);

$threshold = 40; // threshold to consider a pixel "black" — tweak if needed
for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $rgba = imagecolorat($src, $x, $y);
        $r = ($rgba >> 16) & 0xFF;
        $g = ($rgba >> 8) & 0xFF;
        $b = $rgba & 0xFF;
        // If pixel is near-black, make it transparent
        if ($r <= $threshold && $g <= $threshold && $b <= $threshold) {
            // leave pixel transparent
            // already transparent in destination
            continue;
        }
        // copy pixel to destination
        $alpha = ($rgba & 0x7F000000) >> 24; // not reliable across formats; assume fully opaque
        $col = imagecolorallocatealpha($dst, $r, $g, $b, 0);
        imagesetpixel($dst, $x, $y, $col);
    }
}

if (imagepng($dst, $outPath)) {
    echo "Created transparent image: assets/img/logo2_transparent.png<br>";
    echo "You can now refresh the About page to see the updated icon.";
} else {
    echo "Failed to write output file: $outPath";
}

imagedestroy($src);
imagedestroy($dst);

?>
