<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/models/Student.php';

$model = new Student($pdo);

// ---------- POST: delete, update or create, then redirect ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['delete_id'])) {
        $model->delete((int) $_POST['delete_id']);

    } elseif (isset($_POST['update_id'])) {                    // NEW
        $id     = (int) $_POST['update_id'];
        $name   = trim($_POST['name'] ?? '');
        $course = trim($_POST['course'] ?? '');
        if ($name !== '' && $course !== '') {
            $model->update($id, $name, $course);
        }

    } else {
        $name   = trim($_POST['name'] ?? '');
        $course = trim($_POST['course'] ?? '');
        if ($name !== '' && $course !== '') {
            $model->create($name, $course);
        }
    }

    header('Location: index.php');   // Post / Redirect / Get
    exit;
}

// ---------- GET: show the page ----------
$editing = null;                                               // NEW
if (isset($_GET['edit'])) {
    $editing = $model->find((int) $_GET['edit']);              // null if not found
}

$students = $model->all();
require __DIR__ . '/views/students.php';
