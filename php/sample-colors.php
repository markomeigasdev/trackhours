<?php

$im = imagecreatefrompng(dirname(__DIR__) . '/public/logo.png');
$w = imagesx($im);
$h = imagesy($im);
$counts = [];

for ($y = 0; $y < $h; $y += 2) {
    for ($x = 0; $x < $w; $x += 2) {
        $c = imagecolorat($im, $x, $y);
        $a = ($c >> 24) & 0x7F;
        if ($a > 20) {
            continue;
        }
        $r = ($c >> 16) & 255;
        $g = ($c >> 8) & 255;
        $b = $c & 255;
        if ($r > 245 && $g > 245 && $b > 245) {
            continue;
        }
        $key = sprintf('#%02x%02x%02x', $r & 0xF8, $g & 0xF8, $b & 0xF8);
        if (!isset($counts[$key])) {
            $counts[$key] = 0;
        }
        $counts[$key]++;
    }
}

arsort($counts);
$i = 0;
foreach ($counts as $key => $n) {
    echo $key . ' ' . $n . PHP_EOL;
    if (++$i >= 15) {
        break;
    }
}
