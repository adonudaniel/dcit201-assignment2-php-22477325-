<?php
// Name: Xixeshi-Adonu Daniel | Student ID: 22477325 | Question 1
declare(strict_types=1);
class StudentRecord {
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Invalid: StudentID has to be 8 digits.");
        }
        $this->setName($name);
    }
 public function setName(string $name): void {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $trimmed;
    }

    public function getName(): string {
        return $this->name;
    }
public function addScore(string $courseCode, float $score): bool {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int {
        return count($this->scores);
    }

    public function getAverage(): float {
        if (empty($this->scores)) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string {
        if (!isset($this->scores[$courseCode])) {
            return 'N/A';
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default      => 'F',
        };
    }
    
}
   