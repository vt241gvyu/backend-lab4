<?php
declare(strict_types=1);

require_once __DIR__ . '/Human.php';

class Student extends Human
{
    private string $university = '';
    private int $course = 1;

    public function getUniversity(): string
    {
        return $this->university;
    }

    public function setUniversity(string $university): void
    {
        $this->university = $university;
    }

    public function getCourse(): int
    {
        return $this->course;
    }

    public function setCourse(int $course): void
    {
        $this->course = $course;
    }

    public function nextCourse(): void
    {
        $this->course++;
    }

    protected function birthMessage(): string
    {
        return 'Студент радіє поповненню в родині.';
    }

    public function cleanRoom(): string
    {
        return 'Студент прибрав свою кімнату та розклав конспекти по місцях.';
    }

    public function cleanKitchen(): string
    {
        return 'Студент помив посуд і навів порядок на кухні.';
    }
}
