<?php
// process.php - password rules, IP check, $GLOBALS, hashing
require_once "config.php";

// ---- STEP 1: CLEAN ----
function test_input($data) {
    if (!is_string($data)) {
        return "";
    }
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// $GLOBALS lets a function change a global variable ($errors) without "global $errors"
function addError($field, $message) {
    $GLOBALS["errors"][$field] = $message;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$errors = [];
$file = __DIR__ . "/data/accounts.txt";

// ---- STEP 2: COLLECT ----
$username = test_input($_POST["username"] ?? "");
$email    = test_input($_POST["email"] ?? "");
$password = test_input($_POST["password"] ?? "");
$confirm  = test_input($_POST["confirm_password"] ?? "");
$role     = test_input($_POST["role"] ?? "");
$ip       = test_input($_POST["ip"] ?? "");

// ---- STEP 3: VALIDATE ----
if ($username === "") {
    addError("username", "Username is required.");
} elseif (!preg_match("/^[a-zA-Z0-9_]{4,15}$/", $username)) {
    addError("username", "4 to 15 characters: letters, numbers and underscore only.");
} else {
    // username must be unique
    if (file_exists($file)) {
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $row = json_decode($line, true);
            if (is_array($row) && strtolower($row["username"] ?? "") === strtolower($username)) {
                addError("username", "This username is already taken.");
                break;
            }
        }
    }
}

if ($email === "") {
    addError("email", "E-mail is required.");
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    addError("email", "Invalid e-mail format.");
}

// Password rules: length + at least one upper, one lower, one digit
if ($password === "") {
    addError("password", "Password is required.");
} elseif (strlen($password) < 8) {
    addError("password", "Password must be at least 8 characters.");
} elseif (!preg_match("/[A-Z]/", $password) ||
          !preg_match("/[a-z]/", $password) ||
          !preg_match("/[0-9]/", $password)) {
    addError("password", "Use at least one capital letter, one small letter and one number.");
} elseif ($username !== "" && stripos($password, $username) !== false) {
    addError("password", "Password must not contain the username.");
}

// Two fields must match
if ($confirm === "") {
    addError("confirm_password", "Please confirm the password.");
} elseif ($password !== $confirm) {
    addError("confirm_password", "Passwords do not match.");
}

if ($role === "") {
    addError("role", "Please select a role.");
} elseif (!in_array($role, $roles, true)) {
    addError("role", "Invalid role.");
}

// IP address: FILTER_VALIDATE_IP, only the old IPv4 style here
if ($ip === "") {
    addError("ip", "IP address is required.");
} elseif (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
    addError("ip", "Invalid IPv4 address (example 192.168.0.10).");
}

// ---- STEP 4: RESULT ----
if (count($errors) == 0) {
    $dir = __DIR__ . "/data";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $row = [
        "username" => $username,
        "email"    => $email,
        "role"     => $role,
        "ip"       => $ip,
        "password_hash" => password_hash($password, PASSWORD_DEFAULT), // never save the plain password
        "created"  => date("Y-m-d H:i:s")
    ];
    if (file_put_contents($file, json_encode($row) . PHP_EOL, FILE_APPEND | LOCK_EX) !== false) {
        header("Location: success.php?username=" . urlencode($username));
        exit();
    }
    addError("username", "The server could not save the account. Check the data folder.");
}

// the password fields are not sent back
$old = ["username" => $username, "email" => $email, "role" => $role, "ip" => $ip];
include "index.php";
