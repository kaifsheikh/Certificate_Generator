<?php
header('Content-Type: image/png'); // for PNG

if (isset($_POST['name'])) {
    $name = $_POST['name'];

// Load certificate template
$image = imagecreatefrompng("certificate.png");

// Allocate text color (black)
$color = imagecolorallocate($image, 0, 0, 0);

// Set path to font
$font = __DIR__ . "/fonts/GreatVibes-Regular.ttf";

// Font size
$fontSize = 100;

// Calculate text box dimensions
$bbox = imagettfbbox($fontSize, 0, $font, $name);
$textWidth = $bbox[2] - $bbox[0];

// Calculate X to center text (adjust Y as needed)
$imageWidth = imagesx($image);
$x = ($imageWidth - $textWidth) / 2;
$y = 650; // Adjust vertical position as needed

// Add name to image
imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $name);

// Output image
header("Content-Type: image/png");
imagepng($image);
imagedestroy($image);
}
?>
