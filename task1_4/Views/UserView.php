<?php
declare(strict_types=1);

namespace Views;

/**
 * Клас представлення користувача.
 * Відповідає за виведення тексту на сторінку.
 */
class UserView
{
    public function render(string $data): string
    {
        return "<div class=\"card\"><h3>Дані користувача</h3><p>{$data}</p></div>";
    }
}
