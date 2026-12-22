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

    
}
   