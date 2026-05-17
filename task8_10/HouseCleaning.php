<?php
declare(strict_types=1);

interface HouseCleaning
{
    public function cleanRoom(): string;

    public function cleanKitchen(): string;
}
