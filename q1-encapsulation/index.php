<?php

declare(strict_types=1);

/**
 * Name: Peggy Frimpong
 * Student ID: 22487319
 * Question: Q1 - Encapsulation
 */

final class StudentRecord
{
    /** @var array<string, float> */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (preg_match('/^\d{8}$/', $this->studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Student name cannot be empty.');
        }
        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1) {
            return false;
        }
        if ($score < 0.0 || $score > 100.0) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }

        $score = (int) floor($this->scores[$courseCode]);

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

$record = new StudentRecord('22487319', '  Peggy Frimpong  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

$results = [
    'DCIT 201 add' => $record->addScore('DCIT 201', 84.5),
    'MATH 223 add' => $record->addScore('MATH 223', 72.0),
    'STAT 221 add' => $record->addScore('STAT 221', 48.0),
    'Above 100 rejected' => $record->addScore('DCIT 203', 105.0),
    'Duplicate rejected' => $record->addScore('DCIT 201', 90.0),
    'Bad format rejected' => $record->addScore('dcit201', 75.0),
];

foreach ($results as $label => $ok) {
    echo sprintf("  %-22s => %s\n", $label, $ok ? 'true' : 'false');
}

echo "Courses: {$record->getCourseCount()}, Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'MATH 223', 'STAT 221', 'DCIT 205'] as $code) {
    echo "  {$code}: score=" . ($record->getScore($code) ?? 'null') . ", grade={$record->getGrade($code)}\n";
}

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name caught: {$e->getMessage()}\n";
}

try {
    $record->scores = [];
} catch (Throwable $e) {
    echo "Private \$scores access caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "Readonly \$studentId mutation caught: {$e->getMessage()}\n";
}