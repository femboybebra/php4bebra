<?php
/**
 * index.php
 * Главная страница: формы для проверки капчи и отправки email.
 * 
 * Принципы из Лекции 4:
 * - session_start(): Доступ к данным сессии (код капчи).
 * - $_POST: Обработка данных формы.
 * - header(): Перенаправление после успешной отправки (Post/Redirect/Get паттерн).
 * - http_response_code(): Установка кодов ответа сервера.
 */

// Запуск сессии
session_start();

$message = '';
$messageType = ''; // 'success' или 'error'

// ==========================================
// ЛОГИКА ПРОВЕРКИ CAPTCHA
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'check_captcha') {
    $userInput = strtoupper(trim($_POST['captcha_input']));
    
    if (isset($_SESSION['captcha_code']) && $userInput === $_SESSION['captcha_code']) {
        $message = 'CAPTCHA пройдена успешно!';
        $messageType = 'success';
        // Здесь можно выполнить целевое действие, если капча верна
    } else {
        $message = 'Неверный код капчи. Попробуйте снова.';
        $messageType = 'error';
        // Генерируем новый код для безопасности
        // (Это происходит автоматически при перезагрузке страницы или обновлении картинки)
    }
}

// ==========================================
// ЛОГИКА ОТПРАВКИ EMAIL
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_email') {
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $messageText = trim($_POST['message']);
    
    // Простая валидация
    $error = false;
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Введите корректный Email получателя.';
        $messageType = 'error';
        $error = true;
    } elseif (empty($subject)) {
        $message = 'Введите тему письма.';
        $messageType = 'error';
        $error = true;
    } elseif (empty($messageText)) {
        $message = 'Введите текст сообщения.';
        $messageType = 'error';
        $error = true;
    }
    
    if (!$error) {
        // Формирование заголовков (из Лекции 4: важность правильных заголовков)
        // Указываем кодировку и тип контента, чтобы русские буквы отображались корректно
        $headers = "From: no-reply@localhost\r\n";
        $headers .= "Reply-To: no-reply@localhost\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        // Формирование тела письма в HTML
        $body = "<h2>Новое сообщение с сайта</h2>";
        $body .= "<p><strong>От кого:</strong> {$email}</p>";
        $body .= "<p><strong>Сообщение:</strong><br>{$messageText}</p>";
        
        // Попытка отправки
        // Примечание: функция mail() работает только если настроен почтовый сервер (в OpenServer это обычно есть)
        if (mail($email, $subject, $body, $headers)) {
            // Успешная отправка
            // Можно использовать http_response_code(200);
            
            // Перенаправление, чтобы избежать повторной отправки при обновлении страницы
            // Передаем флаг успеха через сессию или GET параметр
            $_SESSION['email_sent'] = true;
            header("Location: index.php?status=sent");
            exit;
        } else {
            $message = 'Ошибка при отправке письма. Проверьте настройки почтового сервера.';
            $messageType = 'error';
        }
    }
}

// Проверка флага успешной отправки после перенаправления
if (isset($_GET['status']) && $_GET['status'] === 'sent' && isset($_SESSION['email_sent'])) {
    $message = 'Письмо успешно отправлено!';
    $messageType = 'success';
    unset($_SESSION['email_sent']); // Сбрасываем флаг
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторная №4: Email и Captcha</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #333; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #333; color: #fff; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; }
        button:hover { background: #555; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .captcha-block { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .captcha-block img { border: 1px solid #ccc; }
        .refresh-btn { text-decoration: none; font-size: 12px; color: #007bff; }
    </style>
</head>
<body>

<div class="container">
    <h1>Лабораторная работа №4</h1>

    <!-- Вывод сообщений -->
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- ЗАДАНИЕ 1: CAPTCHA -->
    <section>
        <h2>Задание 1: Проверка CAPTCHA</h2>
        <p>Введите символы с изображения. Длина кода увеличена, используются только буквы.</p>
        
        <form method="POST">
            <input type="hidden" name="action" value="check_captcha">
            
            <div class="captcha-block">
                <!-- Изображение генерируется скриптом captcha.php -->
                <img src="captcha.php" alt="Captcha" id="captchaImage">
                <!-- Кнопка обновления без перезагрузки всей страницы (через JS меняем src) -->
                <a href="#" class="refresh-btn" onclick="document.getElementById('captchaImage').src = 'captcha.php?' + Math.random(); return false;">Обновить</a>
            </div>

            <div class="form-group">
                <label for="captcha_input">Код с картинки:</label>
                <input type="text" id="captcha_input" name="captcha_input" required autocomplete="off">
            </div>

            <button type="submit">Проверить</button>
        </form>
    </section>

    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

    <!-- ЗАДАНИЕ 2: ОТПРАВКА EMAIL -->
    <section>
        <h2>Задание 2: Отправка Email</h2>
        <p>Заполните форму для отправки тестового письма.</p>

        <form method="POST">
            <input type="hidden" name="action" value="send_email">

            <div class="form-group">
                <label for="email">Email получателя:</label>
                <input type="email" id="email" name="email" required placeholder="example@mail.com">
            </div>

            <div class="form-group">
                <label for="subject">Тема:</label>
                <input type="text" id="subject" name="subject" required placeholder="Тема письма">
            </div>

            <div class="form-group">
                <label for="message">Сообщение:</label>
                <textarea id="message" name="message" rows="5" required placeholder="Текст сообщения..."></textarea>
            </div>

            <button type="submit">Отправить письмо</button>
        </form>
    </section>
</div>

</body>
</html>
