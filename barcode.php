<?php
$text       = $_GET['text'] ?? '0';
$codetype   = strtolower($_GET['codetype'] ?? 'code128');
$size       = max(10, (int) ($_GET['size'] ?? 20));
$sizefactor = max(1, (int) ($_GET['sizefactor'] ?? 2));
$print      = ($_GET['print'] ?? 'false') === 'true';

if ($text === '') {
    $text = '0';
}

// Pola Code 128B (karakter ASCII 32..126)
$patterns = [
    '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312', '132212', '221213',
    '221312', '231212', '112232', '122132', '122231', '113222', '123122', '123221', '223211', '221132',
    '221231', '213212', '223112', '312131', '311222', '321122', '321221', '312212', '322112', '322211',
    '212123', '212321', '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
    '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121', '313121', '211331',
    '231131', '213113', '213311', '213131', '311123', '311321', '331121', '312113', '312311', '332111',
    '314111', '221411', '431111', '111224', '111422', '121124', '121421', '141122', '141221', '112214',
    '112412', '122114', '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
    '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112', '421211', '212141',
    '214121', '412121', '111143', '111341', '131141', '114113', '114311', '411113', '411311', '113141',
    '114131', '311141', '411131', '211412', '211214', '211412', '2331112'
];

$startCodeB = 104;
$stopCode   = 106;
$checksum   = $startCodeB;
$codes      = [$startCodeB];

$len = strlen($text);
for ($i = 0; $i < $len; $i++) {
    $ascii = ord($text[$i]);
    $value = ($ascii >= 32 && $ascii <= 126) ? ($ascii - 32) : 0;
    $codes[] = $value;
    $checksum += ($i + 1) * $value;
}

$codes[] = $checksum % 103;
$codes[] = $stopCode;

$barPattern = '';
foreach ($codes as $codeIdx) {
    $barPattern .= $patterns[$codeIdx] ?? $patterns[0];
}

$quietZone = 10 * $sizefactor;
$barsWidth = 0;
$pLen = strlen($barPattern);
for ($i = 0; $i < $pLen; $i++) {
    $barsWidth += ((int) $barPattern[$i]) * $sizefactor;
}

$textHeight = $print ? 18 : 0;
$width      = $barsWidth + ($quietZone * 2);
$height     = $size + $textHeight + 10;

$image = imagecreate($width, $height);
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);

imagefilledrectangle($image, 0, 0, $width, $height, $white);

$x = $quietZone;
for ($i = 0; $i < $pLen; $i++) {
    $w = ((int) $barPattern[$i]) * $sizefactor;
    if ($i % 2 === 0) {
        imagefilledrectangle($image, $x, 5, $x + $w - 1, 5 + $size, $black);
    }
    $x += $w;
}

if ($print) {
    $font = 3;
    $textWidth = imagefontwidth($font) * strlen($text);
    $textX = (int) (($width - $textWidth) / 2);
    $textY = 5 + $size + 3;
    imagestring($image, $font, $textX, $textY, $text, $black);
}

header('Content-Type: image/png');
header('Cache-Control: no-cache, must-revalidate');
imagepng($image);
imagedestroy($image);