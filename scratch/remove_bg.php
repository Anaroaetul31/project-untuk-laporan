<?php
$src = 'public/images/perusahaan/fbrnew.png';
$img = imagecreatefrompng($src);
imagepalettetotruecolor($img);
$w = imagesx($img);
$h = imagesy($img);
$out = imagecreatetruecolor($w, $h);
imagealphablending($out, false);
imagesavealpha($out, true);
$trans = imagecolorallocatealpha($out, 255, 255, 255, 127);
imagefill($out, 0, 0, $trans);

for($y=0; $y<$h; $y++){
    for($x=0; $x<$w; $x++){
        $c = imagecolorat($img, $x, $y);
        $r = ($c >> 16) & 0xFF;
        $g = ($c >> 8) & 0xFF;
        $b = $c & 0xFF;
        if($r > 240 && $g > 240 && $b > 240) {
            imagesetpixel($out, $x, $y, $trans);
        } else {
            // Keep original pixel but ensure it's fully opaque if it was originally
            $alpha = ($c >> 24) & 0x7F;
            $newC = imagecolorallocatealpha($out, $r, $g, $b, $alpha);
            imagesetpixel($out, $x, $y, $newC);
        }
    }
}
imagepng($out, 'public/images/perusahaan/fbrnew_trans.png');
echo "Done";
