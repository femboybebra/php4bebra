<?php
session_start();

if (isset($_SESSION['captcha']) && isset($_GET['userCaptcha'])) {
    if ($_GET['userCaptcha'] === $_SESSION['captcha']) {
        $_SESSION['msg']     = 'Верно! Капча введена правильно.';
        $_SESSION['msg_type'] = 'success';
    } else {
        $_SESSION['msg']     = 'Неверно! Попробуйте ещё раз.';
        $_SESSION['msg_type'] = 'error';
    }
}

header('Location: /');
