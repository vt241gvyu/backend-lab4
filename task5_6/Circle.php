<?php
declare(strict_types=1);

class Circle
{
    private float $x;
    private float $y;
    private float $radius;

    public function __construct(float $x, float $y, float $radius)
    {
        $this->x = $x;
        $this->y = $y;
        $this->radius = $radius;
    }

    public function getX(): float
    {
        return $this->x;
    }

    public function getY(): float
    {
        return $this->y;
    }

    public function getRadius(): float
    {
        return $this->radius;
    }

    public function setX(float $x): void
    {
        $this->x = $x;
    }

    public function setY(float $y): void
    {
        $this->y = $y;
    }

    public function setRadius(float $radius): void
    {
        $this->radius = $radius;
    }

    public function __toString(): string
    {
        return "Коло з центром ({$this->x}; {$this->y}) і радіусом {$this->radius}";
    }

    public function isIntersecting(Circle $circle): bool
    {
        $dx = $this->x - $circle->getX();
        $dy = $this->y - $circle->getY();
        $distance = hypot($dx, $dy);

        return $distance <= ($this->radius + $circle->getRadius());
    }
}
