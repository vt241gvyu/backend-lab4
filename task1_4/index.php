<?php
declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

use Controllers\UserController;
use Models\UserModel;
use Views\UserView;

$model = new UserModel();
$data = $model->getUserData();

$view = new UserView();
$viewOutput = $view->render($data);

$controller = new UserController();
$controllerMessage = $controller->showMessage();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання 1-4</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h1>Завдання 1-4</h1>
    <p class="muted">Перевірка каталогів класів, автозавантаження та namespace.</p>

    <div class="card">
        <h3>Результат роботи моделі</h3>
        <p><?= htmlspecialchars($data, ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <?= $viewOutput ?>

    <div class="card">
        <h3>Результат роботи контролера</h3>
        <p><?= htmlspecialchars($controllerMessage, ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <p><strong>Висновок:</strong> класи підключаються автоматично через <code>spl_autoload_register</code> з урахуванням namespace.</p>
    <a class="back-link" href="../index.php">Повернутися на головну сторінку</a>
</div>
</body>
</html>
