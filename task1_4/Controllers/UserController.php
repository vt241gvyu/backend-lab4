<?php
declare(strict_types=1);

namespace Controllers;

/**
 * Клас контролера користувача.
 * Повертає просте повідомлення для демонстрації роботи контролера.
 */
class UserController
{
    public function showMessage(): string
    {
        return 'Контролер успішно обробив звернення до даних користувача.';
    }
}
