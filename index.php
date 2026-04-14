<?php session_start(); ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Капча</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 40px auto; padding: 0 20px; }
        h1 { color: #333; }
        img { border: 1px solid #ccc; border-radius: 4px; display: block; }
        input[type="text"] {
            padding: 8px; margin-top: 8px; font-size: 16px;
            border: 1px solid #ccc; border-radius: 4px; width: 200px;
        }
        button {
            padding: 8px 16px; margin-top: 8px;
            background: #4a90e2; color: #fff;
            border: none; border-radius: 4px; cursor: pointer; font-size: 14px;
        }
        button:hover { background: #357abd; }
        #btn-generate {
            background: #888; margin-top: 10px;
        }
        #btn-generate:hover { background: #666; }
        .msg-success { color: #2e7d32; background: #e8f5e9; padding: 10px; border-radius: 4px; margin-top: 10px; }
        .msg-error   { color: #c62828; background: #ffebee; padding: 10px; border-radius: 4px; margin-top: 10px; }
        .hint { font-size: 12px; color: #777; margin-top: 4px; }
        .links { margin-top: 20px; }
        .links a { color: #4a90e2; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Задание 1: Капча</h1>

    <img id="captcha" src="captcha.php" alt="captcha">
    <p class="hint">Капча содержит 5 символов (буквы и цифры, регистр важен)</p>

    <form action="verifyCaptcha.php" method="GET">
        <label>
            <input type="text" name="userCaptcha" placeholder="Введите символы" autocomplete="off">
        </label>
        <br>
        <button type="submit">Проверить</button>
    </form>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="msg-<?= $_SESSION['msg_type'] ?>">
            <?= htmlspecialchars($_SESSION['msg']) ?>
        </div>
        <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
    <?php endif; ?>

    <br>
    <button id="btn-generate" onclick="generate()">Сгенерировать новую капчу</button>

    <div class="links">
        <a href="/email.php">Задание 2: Отправка письма &rarr;</a>
    </div>

<script>
    function generate() {
        document.getElementById('captcha').setAttribute('src', 'captcha.php?r=' + Math.random());
    }
</script>
</body>
</html>
