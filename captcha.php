<?php
session_start();

$width          = 160;           // ширина картинки (увеличена для 5 символов)
$height         = 60;            // высота картинки
$font_size      = 17.5;          // базовый размер шрифта
$let_amount     = 5;             // количество символов (изменено: было 3, стало 5)
$fon_let_amount = 50;            // количество символов на заднем фоне (изменено: было 30)
$path_fonts     = 'fonts/';      // путь к папке со шрифтами

// символы, которые будут использованы (изменено: добавлены заглавные буквы и расширен набор)
$letters = [
    'A','B','C','D','E','F','G','H','J','K','M','N','P','R','S','T','W','X','Y','Z',
    'a','b','c','d','e','f','g','h','j','k','m','n','p','r','s','t','w','x','y','z',
    '2','3','4','5','6','7','8','9'
];

// цвета для символов (тёмные, чтобы хорошо читались)
$colors = ['10','30','50','70','90','110','130','150','170','190','210','230'];

// создание цветной картинки
$src = imagecreatetruecolor($width, $height);

// фон картинки — светло-серый (изменено: было белым)
$fon = imagecolorallocate($src, 240, 240, 240);
imagefill($src, 0, 0, $fon);

// горизонтальные полосы шума (изменено: добавлено)
for ($i = 0; $i < 6; $i++) {
    $lineColor = imagecolorallocatealpha($src, rand(100, 200), rand(100, 200), rand(100, 200), 80);
    imageline($src, 0, rand(0, $height), $width, rand(0, $height), $lineColor);
}

// загрузка шрифтов из директории
$fonts = [];
$dir   = opendir($path_fonts);
while ($fontName = readdir($dir)) {
    if ($fontName !== '.' && $fontName !== '..') {
        $fonts[] = $fontName;
    }
}
closedir($dir);

// генерация рандомного фона из символов
for ($i = 0; $i < $fon_let_amount; $i++) {
    $color  = imagecolorallocatealpha($src, rand(0, 255), rand(0, 255), rand(0, 255), 100);
    $font   = $path_fonts . $fonts[rand(0, count($fonts) - 1)];
    $letter = $letters[rand(0, count($letters) - 1)];
    $size   = rand($font_size - 2, $font_size + 2);
    imagettftext($src, $size, rand(0, 45), rand($width * 0.1, $width - $width * 0.1), rand($height * 0.2, $height), $color, $font, $letter);
}

// генерация самой надписи капчи
$cod = [];
for ($i = 0; $i < $let_amount; $i++) {
    // цвет символа капчи — тёмный, чтобы был читаемым
    $color  = imagecolorallocatealpha(
        $src,
        $colors[rand(0, count($colors) - 1)],
        $colors[rand(0, count($colors) - 1)],
        $colors[rand(0, count($colors) - 1)],
        rand(20, 40)
    );
    $font   = $path_fonts . $fonts[rand(0, count($fonts) - 1)];
    $letter = $letters[rand(0, count($letters) - 1)];
    $size   = rand($font_size * 2.1 - 2, $font_size * 2.1 + 2);
    $x      = ($i + 1) * ($width / ($let_amount + 1)) - 10 + rand(-3, 3);  // равномерное распределение по ширине
    $y      = (($height * 2) / 3) + rand(0, 5);
    $cod[]  = $letter;
    imagettftext($src, $size, rand(-15, 15), $x, $y, $color, $font, $letter); // изменено: угол от -15 до 15
}

// сохраняем код капчи в сессии
$_SESSION['captcha'] = implode('', $cod);

header('Content-type: image/jpeg');
imagejpeg($src);
imagedestroy($src);
