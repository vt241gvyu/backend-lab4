<?php
declare(strict_types=1);

require_once __DIR__ . '/Circle.php';

$circle = new Circle(5, 10, 15);

$before = (string) $circle;
$x = $circle->getX();
$y = $circle->getY();
$radius = $circle->getRadius();

$circle->setX(20);
$circle->setY(30);
$circle->setRadius(12);
$after = (string) $circle;

$circle1 = new Circle(0, 0, 10);
$circle2 = new Circle(8, 0, 6);
$intersecting = $circle1->isIntersecting($circle2);

$circle3 = new Circle(0, 0, 5);
$circle4 = new Circle(30, 30, 4);
$notIntersecting = $circle3->isIntersecting($circle4);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання 5-6</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h1>Завдання 5-6</h1>
    <p class="muted">Клас <code>Circle</code>, методи доступу, <code>__toString()</code> та перевірка перетину.</p>

    <div class="card">
        <h3>Початковий стан кола</h3>
        <p><?= htmlspecialchars($before, ENT_QUOTES, 'UTF-8') ?></p>
        <ul>
            <li>X: <?= $x ?></li>
            <li>Y: <?= $y ?></li>
            <li>Радіус: <?= $radius ?></li>
        </ul>
    </div>

    <div class="card">
        <h3>Стан після зміни через set-методи</h3>
        <p><?= htmlspecialchars($after, ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <div class="card">
        <h3>Перевірка перетину №1</h3>
        <p>Перше коло: <?= htmlspecialchars((string) $circle1, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Друге коло: <?= htmlspecialchars((string) $circle2, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Результат:</strong> <?= $intersecting ? 'Кола перетинаються.' : 'Кола не перетинаються.' ?></p>
    </div>

    <div class="card">
        <h3>Перевірка перетину №2</h3>
        <p>Третє коло: <?= htmlspecialchars((string) $circle3, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Четверте коло: <?= htmlspecialchars((string) $circle4, ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Результат:</strong> <?= $notIntersecting ? 'Кола перетинаються.' : 'Кола не перетинаються.' ?></p>
    </div>

    <a class="back-link" href="../index.php">Повернутися на головну сторінку</a>
</div>
</body>
</html>
