<?php
/**
 * Create Default Social Media Image
 * Run this script once to generate a default social media image
 */

// Create a 1200x630 image for social media
$width = 1200;
$height = 630;

// Create image
$image = imagecreatetruecolor($width, $height);

// Colors
$bg_color = imagecolorallocate($image, 93, 92, 222); // #5D5CDE
$white = imagecolorallocate($image, 255, 255, 255);
$light_purple = imagecolorallocate($image, 139, 138, 255);

// Fill background with gradient effect
imagefill($image, 0, 0, $bg_color);

// Add gradient effect
for ($i = 0; $i < $height; $i++) {
    $alpha = ($i / $height) * 30;
    $gradient_color = imagecolorallocatealpha($image, 74, 73, 184, $alpha);
    imageline($image, 0, $i, $width, $i, $gradient_color);
}

// Add title text
$font_size = 48;
$title = "QR Code Generator";
$subtitle = "Professional • Free • High Quality";

// Calculate text positions
$title_box = imagettfbbox($font_size, 0, __DIR__ . '/arial.ttf', $title);
$title_width = $title_box[4] - $title_box[0];
$title_x = ($width - $title_width) / 2;
$title_y = ($height / 2) - 50;

// Add title (with shadow effect)
imagettftext($image, $font_size, 0, $title_x + 3, $title_y + 3, imagecolorallocatealpha($image, 0, 0, 0, 50), __DIR__ . '/arial.ttf', $title);
imagettftext($image, $font_size, 0, $title_x, $title_y, $white, __DIR__ . '/arial.ttf', $title);

// Add subtitle
$subtitle_font_size = 24;
$subtitle_box = imagettfbbox($subtitle_font_size, 0, __DIR__ . '/arial.ttf', $subtitle);
$subtitle_width = $subtitle_box[4] - $subtitle_box[0];
$subtitle_x = ($width - $subtitle_width) / 2;
$subtitle_y = $title_y + 80;

imagettftext($image, $subtitle_font_size, 0, $subtitle_x, $subtitle_y, $light_purple, __DIR__ . '/arial.ttf', $subtitle);

// Add QR code icon (simple squares)
$qr_size = 120;
$qr_x = ($width - $qr_size) / 2;
$qr_y = $title_y - 200;

// Draw simple QR pattern
for ($i = 0; $i < 8; $i++) {
    for ($j = 0; $j < 8; $j++) {
        if (($i + $j) % 2 == 0) {
            $square_size = 12;
            $x = $qr_x + ($i * 15);
            $y = $qr_y + ($j * 15);
            imagefilledrectangle($image, $x, $y, $x + $square_size, $y + $square_size, $white);
        }
    }
}

// Create assets directory if it doesn't exist
if (!file_exists(__DIR__ . '/assets')) {
    mkdir(__DIR__ . '/assets', 0755, true);
}

// Save image
$output_path = __DIR__ . '/assets/default-social-image.jpg';
imagejpeg($image, $output_path, 90);
imagedestroy($image);

echo "Default social media image created at: " . $output_path . "\n";
echo "Image size: " . $width . "x" . $height . " pixels\n";
echo "File size: " . round(filesize($output_path) / 1024, 2) . " KB\n";
?>
