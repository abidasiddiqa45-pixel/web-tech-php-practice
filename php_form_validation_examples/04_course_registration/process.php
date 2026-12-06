<?php
// process.php - validates the registration and creates a Registration object
require_once "config.php";
require_once "Registration.php";

// ---- STEP 1: CLEAN ----
function test_input($data) {
    if (!is_string($data)) {
        return "";
    }
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$errors = [];

// ---- STEP 2: COLLECT ----
$name       = test_input($_POST["name"] ?? "");
$student_id = test_input($_POST["student_id"] ?? "");
$email      = test_input($_POST["email"] ?? "");
$department = test_input($_POST["department"] ?? "");
// an unchecked checkbox is not sent at all, so use isset()
$terms      = isset($_POST["terms"]) ? test_input($_POST["terms"]) : "";

// ---- STEP 3: VALIDATE ----
if ($name === "") {
    $errors["name"] = "Name is required.";
} elseif (!preg_match("/^[a-zA-Z' .-]+$/", $name)) {
    $errors["name"] = "Name can contain letters and spaces only.";
}

// ID pattern 22-12345-1 : two digits, five digits, one digit
if ($student_id === "") {
    $errors["student_id"] = "Student ID is required.";
} elseif (!preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $student_id)) {
    $errors["student_id"] = "ID must look like 22-12345-1.";
} elseif (Registration::findById($student_id) !== null) {
    // a business rule: the same ID cannot register twice
    $errors["student_id"] = "This ID is already registered.";
}

if ($email === "") {
    $errors["email"] = "E-mail is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Invalid e-mail format.";
}

if ($department === "") {
    $errors["department"] = "Please select a department.";
} elseif (!in_array($department, $departments, true)) {
    $errors["department"] = "Invalid department.";
}

if ($terms !== "yes") {
    $errors["terms"] = "You must accept the terms.";
}

// ---- STEP 4: RESULT ----
if (count($errors) == 0) {
    // create the object ONLY when there are no errors
    $registration = new Registration($name, $student_id, $email, $department);
    if ($registration->save()) {
        header("Location: success.php?id=" . urlencode($registration->studentId));
        exit();
    }
    $errors["name"] = "The server could not save the registration. Check the data folder.";
}

$old = [
    "name" => $name, "student_id" => $student_id, "email" => $email,
    "department" => $department, "terms" => $terms
];
include "index.php";
