<?php
declare(strict_types=1);

require_once __DIR__ . '/FileManager.php';

$testFile = 'file1.txt';

FileManager::clear($testFile);
FileManager::write($testFile, 'Перший рядок для перевірки запису.');
FileManager::write($testFile, 'Другий рядок було дописано у файл.');
$contentAfterWrite = FileManager::read($testFile);

FileManager::clear($testFile);
$contentAfterClear = FileManager::read($testFile);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання 7</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h1>Завдання 7</h1>
    <p class="muted">Статичні властивості і методи в класі <code>FileManager</code>.</p>

    <div class="card">
        <h3>Файли в директорії text</h3>
        <ul>
            <li>file1.txt</li>
            <li>file2.txt</li>
            <li>file3.txt</li>
        </ul>
    </div>

    <div class="card">
        <h3>Запис і читання файлу</h3>
        <p><strong>Файл:</strong> <?= htmlspecialchars($testFile, ENT_QUOTES, 'UTF-8') ?></p>
        <div class="message"><?= nl2br(htmlspecialchars($contentAfterWrite, ENT_QUOTES, 'UTF-8')) ?></div>
    </div>

    <div class="card">
        <h3>Очищення файлу</h3>
        <p>
            <strong>Результат після очищення:</strong>
            <?= $contentAfterClear === '' ? 'файл успішно очищено.' : htmlspecialchars($contentAfterClear, ENT_QUOTES, 'UTF-8') ?>
        </p>
    </div>

    <a class="back-link" href="../index.php">Повернутися на головну сторінку</a>
</div>
</body>
</html>
