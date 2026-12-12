<?php
session_start();

$width = 150;
$height = 40;

$image = imagecreate($width, $height);

$bg_color = imagecolorallocate($image, 240, 240, 240);
$text_color = imagecolorallocate($image, 0, 0, 0);
$line_color = imagecolorallocate($image, 200, 200, 200);

imagefill($image, 0, 0, $bg_color);

$num1 = rand(1, 50);
$num2 = rand(1, 50);
$operation = rand(0, 2);

if ($operation == 0) {
    $result = $num1 + $num2;
    $captcha_code = $num1 . '+' . $num2 . '=?';
} elseif ($operation == 1) {
    if ($num1 < $num2) {
        $temp = $num1;
        $num1 = $num2;
        $num2 = $temp;
    }
    $result = $num1 - $num2;
    $captcha_code = $num1 . '-' . $num2 . '=?';
} else {
    // 乘法：因子限制在 1-12，避免结果过大
    $num1 = rand(2, 12);
    $num2 = rand(2, 12);
    $result = $num1 * $num2;
    $captcha_code = $num1 . '×' . $num2 . '=?';
}

// 安全修复 2026-11-25：连同生成时间戳一起存储，供消费端校验过期
$_SESSION['captcha_code'] = $result;
$_SESSION['captcha_ts'] = time();

$font_size = 5;
$x = 10;
$y = 15;

$angle = rand(-10, 10);
$x_offset = rand(-3, 3);
$y_offset = rand(-3, 3);

imagestring($image, $font_size, $x + $x_offset, $y + $y_offset, $captcha_code, $text_color);

for ($i = 0; $i < 5; $i++) {
    $x1 = rand(0, $width);
    $y1 = rand(0, $height);
    $x2 = rand(0, $width);
    $y2 = rand(0, $height);
    imageline($image, $x1, $y1, $x2, $y2, $line_color);
}

for ($i = 0; $i < 100; $i++) {
    $x = rand(0, $width);
    $y = rand(0, $height);
    imagesetpixel($image, $x, $y, $text_color);
}

header('Content-Type: image/png');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

imagepng($image);
imagedestroy($image);
?>
    