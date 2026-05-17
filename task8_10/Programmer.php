<?php
declare(strict_types=1);

require_once __DIR__ . '/Human.php';

class Programmer extends Human
{
    private array $languages = [];
    private string $experience = '';

    public function getLanguages(): array
    {
        return $this->languages;
    }

    public function setLanguages(array $languages): void
    {
        $this->languages = $languages;
    }

    public function getExperience(): string
    {
        return $this->experience;
    }

    public function setExperience(string $experience): void
    {
        $this->experience = $experience;
    }

    public function addLanguage(string $language): void
    {
        $this->languages[] = $language;
    }

    protected function birthMessage(): string
    {
        return 'Програміст повідомляє про радісну подію та планує відпустку.';
    }

    public function cleanRoom(): string
    {
        return 'Програміст прибрав робочий стіл і впорядкував техніку в кімнаті.';
    }

    public function cleanKitchen(): string
    {
        return 'Програміст приготував чай, помив чашки та прибрав кухню.';
    }
}
