<?php
class Student
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // READ: all students
    public function all(): array
    {
        $sql = 'SELECT id, name, course FROM students ORDER BY id';
        return $this->pdo->query($sql)->fetchAll();
    }

    // READ: one student, or null if the id does not exist  (NEW)
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, course FROM students WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    // CREATE
    public function create(string $name, string $course): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO students (name, course) VALUES (?, ?)');
        $stmt->execute([$name, $course]);
    }

    // UPDATE  (NEW)
    public function update(int $id, string $name, string $course): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE students SET name = ?, course = ? WHERE id = ?');
        $stmt->execute([$name, $course, $id]);
    }

    // DELETE
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM students WHERE id = ?');
        $stmt->execute([$id]);
    }
}
