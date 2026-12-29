<?php
declare(strict_types=1);
/*
 * Name:VANDERPUYE PRINCESS
 * Student ID:22435208
 * Question: 1 (Encapsulation)
 */

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be only 8 digits');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Student name must not be empty');
        }
        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $coursecode, float $score): bool
    {
        $normalizedCourseCode = strtoupper(trim($coursecode));

        if ($normalizedCourseCode !== 'DCIT 201' || $score < 0 || $score > 100) {
            return false;
        }

        $this->scores[$normalizedCourseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        $normalizedCourseCode = strtoupper(trim($courseCode));
        return $this->scores[$normalizedCourseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): ?float
    {
        if (empty($this->scores)) {
            return 0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }
    
    public function getGrade(string $courseCode): ?string
    {
        $normalizedCourseCode = strtoupper(trim($courseCode));

        if (!array_key_exists($normalizedCourseCode, $this->scores)) {
            return 'N/A';
        }

        $score = $this->scores[$normalizedCourseCode];

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
    
}