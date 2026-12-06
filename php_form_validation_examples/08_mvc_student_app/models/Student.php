<?php
// Student.php - MODEL (data class). It only holds the data of ONE student.
class Student {
    public int $id;
    public string $name;
    public string $studentId;
    public string $email;
    public string $department;
    public float $cgpa;

    public function __construct($id, $name, $studentId, $email, $department, $cgpa) {
        $this->id = (int) $id;
        $this->name = $name;
        $this->studentId = $studentId;
        $this->email = $email;
        $this->department = $department;
        $this->cgpa = (float) $cgpa;
    }

    // array stored in the JSON file -> Student object
    public static function fromArray($row) {
        return new Student(
            $row["id"] ?? 0,
            $row["name"] ?? "",
            $row["student_id"] ?? "",
            $row["email"] ?? "",
            $row["department"] ?? "",
            $row["cgpa"] ?? 0
        );
    }

    // Student object -> array to store in the JSON file
    public function toArray() {
        return [
            "id"         => $this->id,
            "name"       => $this->name,
            "student_id" => $this->studentId,
            "email"      => $this->email,
            "department" => $this->department,
            "cgpa"       => $this->cgpa
        ];
    }
}
