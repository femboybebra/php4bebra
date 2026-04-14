<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email   = isset($_POST['email'])   ? trim($_POST['email'])   : '';
    $name    = isset($_POST['name'])    ? trim($_POST['name'])    : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Базовая валидация
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['email_msg']      = 'Ошибка: введите корректный email адрес.';
        $_SESSION['email_msg_type'] = 'error';
        header('Location: /email.php');
        exit;
    }

    if (empty($name) || empty($message)) {
        $_SESSION['email_msg']      = 'Ошибка: заполните все поля формы.';
        $_SESSION['email_msg_type'] = 'error';
        header('Location: /email.php');
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->CharSet = 'utf-8';
        $mail->isSMTP();
        $mail->Host       = 'smtp.yandex.ru';          // SMTP-сервер
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@yandex.ru';    // Логин отправителя
        $mail->Password   = 'your_password';            // Пароль отправителя
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('your_email@yandex.ru', 'Лабораторная работа 4');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Письмо от $name (Лаб. работа 4)";
        $mail->AltBody = strip_tags($message);
        $mail->Body    = "
            <h2>Новое сообщение</h2>
            <p><strong>Имя:</strong> " . htmlspecialchars($name) . "</p>
            <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
            <p><strong>Сообщение:</strong></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
        ";

        $mail->send();

        $_SESSION['email_msg']      = "Письмо успешно отправлено на адрес $email!";
        $_SESSION['email_msg_type'] = 'success';

    } catch (Exception $e) {
        $_SESSION['email_msg']      = 'Невозможно отправить письмо: ' . $mail->ErrorInfo;
        $_SESSION['email_msg_type'] = 'error';
    }
} else {
    $_SESSION['email_msg']      = 'Неверный метод запроса.';
    $_SESSION['email_msg_type'] = 'error';
}

header('Location: /email.php');
exit;
