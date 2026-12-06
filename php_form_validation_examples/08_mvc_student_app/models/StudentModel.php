<?php
// StudentModel.php - MODEL: reads/saves the JSON file and validates input.
// It knows nothing about HTML. (Week 11: only this file changes when we move to MySQL.)
require_once __DIR__ . "/Student.php";

class StudentModel {
    const DEPARTMENTS = ["CSE", "EEE", "BBA", "English"];

    private string $file;

    public function __construct() {
        $this->file = __DIR__ . "/../data/students.json";
    }

    // ---------- reading and saving ----------
    public function all() {
        if (!file_exists($this->file)) {
            return [];
        }
        $rows = json_decode(file_get_contents($this->file), true);
        if (!is_array($rows)) {
            return [];
        }
        return array_map(["Student", "fromArray"], $rows);
    }

    private function saveAll($students) {
        $rows = array_map(function ($s) { return $s->toArray(); }, array_values($students));
        return file_put_contents($this->file, json_encode($rows, JSON_PRETTY_PRINT), LOCK_EX) !== false;
    }

    public function find($id) {
        foreach ($this->all() as $s) {
            if ($s->id === (int) $id) {
                return $s;
            }
        }
        return null;
    }

    // search by name, student ID or e-mail
    public function search($q) {
        $all = $this->all();
        if ($q === "") {
            return $all;
        }
        return array_values(array_filter($all, function ($s) use ($q) {
            return stripos($s->name, $q) !== false
                || stripos($s->studentId, $q) !== false
                || stripos($s->email, $q) !== false;
        }));
    }

    private function nextId($students) {
        $max = 0;
        foreach ($students as $s) {
            if ($s->id > $max) $max = $s->id;
        }
        return $max + 1;
    }

    public function create($clean) {
        $students = $this->all();
        $students[] = new Student($this->nextId($students), $clean["name"], $clean["student_id"],
                                  $clean["email"], $clean["department"], $clean["cgpa"]);
        return $this->saveAll($students);
    }

    public function update($id, $clean) {
        $students = $this->all();
        foreach ($students as $i => $s) {
            if ($s->id === (int) $id) {
                $students[$i] = new Student($id, $clean["name"], $clean["student_id"],
                                            $clean["email"], $clean["department"], $clean["cgpa"]);
                return $this->saveAll($students);
            }
        }
        return false;
    }

    public function delete($id) {
        $students = array_filter($this->all(), function ($s) use ($id) {
            return $s->id !== (int) $id;
        });
        return $this->saveAll($students);
    }

    // ---------- validation ----------
    // clean one value: trim + stripslashes
    private function clean($data) {
        if (!is_string($data)) {
            return "";
        }
        return stripslashes(trim($data));
    }

    // Returns [ $clean, $errors ]
    // $ignoreId is used when editing, so a student does not clash with himself.
    public function validate($input, $ignoreId = 0) {
        $clean = [
            "name"       => $this->clean($input["name"] ?? ""),
            "student_id" => $this->clean($input["student_id"] ?? ""),
            "email"      => $this->clean($input["email"] ?? ""),
            "department" => $this->clean($input["department"] ?? ""),
            "cgpa"       => $this->clean($input["cgpa"] ?? "")
        ];
        $errors = [];

        // name
        if ($clean["name"] === "") {
            $errors["name"] = "Name is required.";
        } elseif (!preg_match("/^[a-zA-Z' .-]+$/", $clean["name"])) {
            $errors["name"] = "Name can contain letters and spaces only.";
        } elseif (strlen($clean["name"]) < 3) {
            $errors["name"] = "Name must be at least 3 characters.";
        }

        // student ID: 22-12345-1 and unique
        if ($clean["student_id"] === "") {
            $errors["student_id"] = "Student ID is required.";
        } elseif (!preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $clean["student_id"])) {
            $errors["student_id"] = "ID must look like 22-12345-1.";
        } else {
            foreach ($this->all() as $s) {
                if ($s->studentId === $clean["student_id"] && $s->id !== (int) $ignoreId) {
                    $errors["student_id"] = "This student ID already exists.";
                    break;
                }
            }
        }

        // e-mail
        if ($clean["email"] === "") {
            $errors["email"] = "E-mail is required.";
        } elseif (!filter_var($clean["email"], FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid e-mail format.";
        }

        // department
        if ($clean["department"] === "") {
            $errors["department"] = "Please select a department.";
        } elseif (!in_array($clean["department"], self::DEPARTMENTS, true)) {
            $errors["department"] = "Invalid department.";
        }

        // CGPA: decimal number from 0.00 to 4.00
        if ($clean["cgpa"] === "") {
            $errors["cgpa"] = "CGPA is required.";
        } else {
            $cgpa = filter_var($clean["cgpa"], FILTER_VALIDATE_FLOAT);
            if ($cgpa === false) {
                $errors["cgpa"] = "CGPA must be a number (example 3.50).";
            } elseif ($cgpa < 0 || $cgpa > 4) {
                $errors["cgpa"] = "CGPA must be between 0.00 and 4.00.";
            }
        }

        return [$clean, $errors];
    }
}
