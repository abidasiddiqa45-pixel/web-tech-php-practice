<?php
// Registration.php - the MODEL: one registration object
class Registration {
    public string $name;
    public string $studentId;
    public string $email;
    public string $department;
    public string $createdAt;

    // file where registrations are saved (one JSON line per student)
    const FILE = __DIR__ . "/data/registrations.txt";

    public function __construct($name, $studentId, $email, $department, $createdAt = "") {
        $this->name = $name;
        $this->studentId = $studentId;
        $this->email = $email;
        $this->department = $department;
        $this->createdAt = ($createdAt === "") ? date("Y-m-d H:i:s") : $createdAt;
    }

    public function toArray() {
        return [
            "name" => $this->name, "student_id" => $this->studentId,
            "email" => $this->email, "department" => $this->department,
            "created_at" => $this->createdAt
        ];
    }

    public function save() {
        $dir = dirname(self::FILE);
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        return file_put_contents(self::FILE, json_encode($this->toArray()) . PHP_EOL,
                                 FILE_APPEND | LOCK_EX) !== false;
    }

    // returns the Registration with this ID, or null
    public static function findById($studentId) {
        if (!file_exists(self::FILE)) return null;
        $lines = file(self::FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $row = json_decode($line, true);
            if (is_array($row) && ($row["student_id"] ?? "") === $studentId) {
                return new Registration($row["name"] ?? "", $row["student_id"], $row["email"] ?? "",
                                        $row["department"] ?? "", $row["created_at"] ?? "");
            }
        }
        return null;
    }
}
