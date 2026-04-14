<?php
/**
 * captcha.php
 * Генерация изображения CAPTCHA.
 * 
 * Принципы из Лекции 4:
 * - session_start(): Инициализация сессии для хранения правильного кода на сервере.
 * - header(): Установка заголовка Content-type, чтобы браузер понял, что это изображение, а не текст.
 * - Безопасность: Код хранится в $_SESSION, а не в cookie или скрытых полях.
 */

// 1. Запуск сессии (обязательно до любого вывода)
session_start();

// 2. Настройка параметров капчи
// Увеличенная длина кода (6 символов вместо стандартных 4-5)
$length = 6; 
// Набор символов: только буквы (исключены цифры и похожие символы 0/O, l/1, I)
// Используем только заглавные латинские буквы для простоты распознавания
$chars = 'ABCDEFGHKLMNPRSTUVWXYZ'; 
$charCount = strlen($chars);

// 3. Генерация случайного кода
$captchaCode = '';
for ($i = 0; $i < $length; $i++) {
    $captchaCode .= $chars[rand(0, $charCount - 1)];
}

// Сохраняем код в сессию для последующей проверки
$_SESSION['captcha_code'] = $captchaCode;

// 4. Создание изображения (библиотека GD)
$width = 200;
$height = 60;

// Создаем холст
$image = imagecreatetruecolor($width, $height);

// Цвета
$bgColor = imagecolorallocate($image, 255, 255, 255); // Белый фон
$textColor = imagecolorallocate($image, 0, 0, 0);      // Черный текст
$lineColor = imagecolorallocate($image, 100, 100, 100); // Серый для шума

// Заливаем фон
imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

// Добавляем шум (линии), чтобы усложнить распознавание ботами
for ($i = 0; $i < 5; $i++) {
    imageline($image, 0, rand() % $height, $width, rand() % $height, $lineColor);
}

// Добавляем шум (точки)
for ($i = 0; $i < 50; $i++) {
    imagesetpixel($image, rand() % $width, rand() % $height, $lineColor);
}

// 5. Вывод текста на изображение
// Размер шрифта и позиция (подбираем эмпирически)
$fontSize = 24;
// Центрируем текст примерно
$x = ($width - ($length * 25)) / 2; 
$y = ($height + $fontSize) / 2;

imagestring($image, $fontSize, $x, $y - 10, $captchaCode, $textColor);

// 6. Отправка заголовка и вывод изображения
header('Content-Type: image/png');
imagepng($image);

// Освобождаем память
imagedestroy($image);
