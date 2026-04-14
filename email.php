<?php session_start(); ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отправка письма</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        h1 { color: #333; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea {
            width: 100%; padding: 8px; margin-top: 4px;
            border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        textarea { height: 100px; resize: vertical; }
        button {
            margin-top: 14px; padding: 10px 20px;
            background: #4a90e2; color: #fff;
            border: none; border-radius: 4px; cursor: pointer; font-size: 15px;
        }
        button:hover { background: #357abd; }
        .msg-success { color: #2e7d32; background: #e8f5e9; padding: 10px; border-radius: 4px; margin-top: 12px; }
        .msg-error   { color: #c62828; background: #ffebee; padding: 10px; border-radius: 4px; margin-top: 12px; }
        .back-link { display: inline-block; margin-top: 16px; color: #4a90e2; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Отправка письма через PHP</h1>

    <?php if (isset($_SESSION['email_msg'])): ?>
        <div class="msg-<?= $_SESSION['email_msg_type'] ?>">
            <?= htmlspecialchars($_SESSION['email_msg']) ?>
        </div>
        <?php unset($_SESSION['email_msg'], $_SESSION['email_msg_type']); ?>
    <?php endif; ?>

    <form action="sendEmail.php" method="POST">
        <label for="name">Ваше имя:</label>
        <input type="text" id="name" name="name" required placeholder="Иван Иванов">

        <label for="email">Email получателя:</label>
        <input type="email" id="email" name="email" required placeholder="example@mail.ru">

        <label for="message">Сообщение:</label>
        <textarea id="message" name="message" required placeholder="Введите текст сообщения..."></textarea>

        <button type="submit">Отправить письмо</button>
    </form>

    <a class="back-link" href="/">&larr; К капче</a>
</body>
</html>
