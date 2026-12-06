<?php
// process.php - validates and saves a guestbook comment
header("Content-Type: text/html; charset=UTF-8");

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
$name    = test_input($_POST["name"] ?? "");
$rating  = test_input($_POST["rating"] ?? "");
$comment = test_input($_POST["comment"] ?? "");
$honey   = test_input($_POST["website"] ?? "");

// Honeypot: a human leaves it empty. A robot filled it, so ignore the request quietly.
if ($honey !== "") {
    header("Location: success.php");
    exit();
}

// ---- STEP 3: VALIDATE ----
// \p{L} = any letter of any language (Bangla, Arabic, English ...), the u flag means UTF-8
if ($name === "") {
    $errors["name"] = "Name is required.";
} elseif (mb_strlen($name) > 40) {
    $errors["name"] = "Name must be 40 characters or less.";
} elseif (!preg_match("/^[\p{L}\p{M}' .-]+$/u", $name)) {
    $errors["name"] = "Name can contain letters and spaces only.";
}

$rating_number = filter_var(
    $rating,
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1, "max_range" => 5]]
);
if ($rating === "") {
    $errors["rating"] = "Please give a rating.";
} elseif ($rating_number === false) {
    $errors["rating"] = "Rating must be from 1 to 5.";
}

// mb_strlen counts characters, strlen counts bytes (a Bangla letter is more than 1 byte)
if ($comment === "") {
    $errors["comment"] = "Comment is required.";
} elseif (mb_strlen($comment) < 5) {
    $errors["comment"] = "Comment must be at least 5 characters.";
} elseif (mb_strlen($comment) > 300) {
    $errors["comment"] = "Comment must be 300 characters or less.";
}

// ---- STEP 4: RESULT ----
if (count($errors) == 0) {
    $dir = __DIR__ . "/data";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    // save the text AS TYPED. Escaping happens when it is printed.
    $row = ["name" => $name, "rating" => $rating_number, "comment" => $comment, "time" => date("Y-m-d H:i")];
    $json = json_encode($row, JSON_UNESCAPED_UNICODE);
    if (file_put_contents($dir . "/guestbook.txt", $json . PHP_EOL, FILE_APPEND | LOCK_EX) !== false) {
        header("Location: success.php"); // Post / Redirect / Get
        exit();
    }
    $errors["comment"] = "The server could not save the comment. Check the data folder.";
}

$old = ["name" => $name, "rating" => $rating, "comment" => $comment];
include "index.php";
