<?php
session_start();

header('Content-Type: image/jpeg');
header('Cache-Control: no-store, no-cache, must-revalidate');

$image = imagecreatefromjpeg(__DIR__ . '/noise.jpg');

if (!$image) {
    http_response_code(500);
    exit;
}

$characters = '23456789abcdefghjkmnpqrstuvwxyz';
$captcha = '';

for ($i = 0; $i < 5; $i++) {
    $captcha .= $characters[random_int(0, strlen($characters) - 1)];
}

$_SESSION['captcha'] = $captcha;

$black = imagecolorallocate($image, 20, 20, 20);
$font = 'C:/Windows/Fonts/arial.ttf';

for ($i = 0; $i < strlen($captcha); $i++) {
    $size = random_int(22, 27);
    $angle = random_int(-10, 10);
    $x = 5 + $i * 40;
    $y = random_int(28, 35);

    imagettftext(
        $image,
        $size,
        $angle,
        $x,
        $y,
        $black,
        $font,
        $captcha[$i]
    );
}

imagejpeg($image);
