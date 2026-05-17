<?php
declare(strict_types=1);

namespace Models;

/**
 * Клас моделі користувача.
 * Зберігає прості дані та повертає їх у зручному вигляді.
 */
class UserModel
{
    private string $name;
    private int $age;

    public function __construct(string $name = 'Владислав', int $age = 20)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function getUserData(): string
    {
        return "Ім'я користувача: {$this->name}, вік: {$this->age} років";
    }
}
