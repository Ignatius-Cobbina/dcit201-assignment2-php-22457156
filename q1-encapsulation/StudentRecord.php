<?php

class StudentRecord
{
    public readonly string $studentId;

    private string $name;

    private array $scores = [];

    public function __construct(string $studentId, string $name)
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->studentId = $studentId;
        $this->name = $name;
    }

    public function addScore(string $courseCode, int $score): bool
    {
        if (!preg_match('/\A[A-Z]{4} \d{3}\z/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100 || array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverageScore(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return array_sum($this->scores) / count($this->scores);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }

        $score = $this->scores[$courseCode];

        if ($score >= 80) {
            return 'A';
        }
        if ($score >= 75) {
            return 'B+';
        }
        if ($score >= 70) {
            return 'B';
        }
        if ($score >= 65) {
            return 'C+';
        }
        if ($score >= 60) {
            return 'C';
        }
        if ($score >= 55) {
            return 'D+';
        }
        if ($score >= 50) {
            return 'D';
        }

        return 'F';
    }
}