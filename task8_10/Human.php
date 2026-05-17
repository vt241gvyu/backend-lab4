<?php
declare(strict_types=1);

require_once __DIR__ . '/HouseCleaning.php';

abstract class Human implements HouseCleaning
{
    private string $name = '';
    private float $height = 0;
    private float $weight = 0;
    private int $age = 0;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getHeight(): float
    {
        return $this->height;
    }

    public function setHeight(float $height): void
    {
        $this->height = $height;
    }

    public function getWeight(): float
    {
        return $this->weight;
    }

    public function setWeight(float $weight): void
    {
        $this->weight = $weight;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        $this->age = $age;
    }

    public function giveBirth(): string
    {
        return "Народження: {$this->birthMessage()}";
    }

    abstract protected function birthMessage(): string;
}
