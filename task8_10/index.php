<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/Programmer.php';

$student = new Student();
$student->setName('Владислав');
$student->setHeight(178);
$student->setWeight(72);
$student->setAge(20);
$student->setUniversity('Житомирська політехніка');
$student->setCourse(2);
$student->nextCourse();

$programmer = new Programmer();
$programmer->setName('Олександр');
$programmer->setHeight(182);
$programmer->setWeight(80);
$programmer->setAge(24);
$programmer->setLanguages(['PHP', 'JavaScript']);
$programmer->setExperience('2 роки');
$programmer->addLanguage('SQL');
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання 8-10</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h1>Завдання 8-10</h1>
    <p class="muted">Демонстрація інтерфейсу, абстрактного класу, наслідування та власних методів.</p>

    <div class="card">
        <h3>Об'єкт Student</h3>
        <ul>
            <li>Ім'я: <?= htmlspecialchars($student->getName(), ENT_QUOTES, 'UTF-8') ?></li>
            <li>Вік: <?= $student->getAge() ?> років</li>
            <li>Зріст: <?= $student->getHeight() ?> см</li>
            <li>Вага: <?= $student->getWeight() ?> кг</li>
            <li>Навчальний заклад: <?= htmlspecialchars($student->getUniversity(), ENT_QUOTES, 'UTF-8') ?></li>
            <li>Поточний курс після методу nextCourse(): <?= $student->getCourse() ?></li>
        </ul>
        <p><?= htmlspecialchars($student->giveBirth(), ENT_QUOTES, 'UTF-8') ?></p>
        <p><?= htmlspecialchars($student->cleanRoom(), ENT_QUOTES, 'UTF-8') ?></p>
        <p><?= htmlspecialchars($student->cleanKitchen(), ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <div class="card">
        <h3>Об'єкт Programmer</h3>
        <ul>
            <li>Ім'я: <?= htmlspecialchars($programmer->getName(), ENT_QUOTES, 'UTF-8') ?></li>
            <li>Вік: <?= $programmer->getAge() ?> років</li>
            <li>Зріст: <?= $programmer->getHeight() ?> см</li>
            <li>Вага: <?= $programmer->getWeight() ?> кг</li>
            <li>Досвід: <?= htmlspecialchars($programmer->getExperience(), ENT_QUOTES, 'UTF-8') ?></li>
            <li>Мови програмування: <?= htmlspecialchars(implode(', ', $programmer->getLanguages()), ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
        <p><?= htmlspecialchars($programmer->giveBirth(), ENT_QUOTES, 'UTF-8') ?></p>
        <p><?= htmlspecialchars($programmer->cleanRoom(), ENT_QUOTES, 'UTF-8') ?></p>
        <p><?= htmlspecialchars($programmer->cleanKitchen(), ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <a class="back-link" href="../index.php">Повернутися на головну сторінку</a>
</div>
</body>
</html>
