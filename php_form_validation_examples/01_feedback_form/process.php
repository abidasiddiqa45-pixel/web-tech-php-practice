<?php
// process.php - checks the data sent by index.php

// ---- STEP 1: ONE FUNCTION THAT CLEANS EVERY VALUE ----
function test_input($data) {
    if (!is_string($data)) {      // protects against name[]=x style attacks
        return "";
    }
    $data = trim($data);          // remove spaces at both ends
    $data = stripslashes($data);  // remove backslashes
    return $data;
}

// If someone opens process.php directly (a GET request), send them to the form.
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$errors = [];

// ---- STEP 2: COLLECT THE VALUES ----
$name    = test_input($_POST["name"] ?? "");
$email   = test_input($_POST["email"] ?? "");
$website = test_input($_POST["website"] ?? "");
$comment = test_input($_POST["comment"] ?? "");
$gender  = test_input($_POST["gender"] ?? "");

// ---- STEP 3: VALIDATE ----
// Name: required, letters and white space only
if ($name === "") {
    $errors["name"] = "Name is required.";
} elseif (!preg_match("/^[a-zA-Z' -]+$/", $name)) {
    $errors["name"] = "Only letters and white space allowed.";
}

// E-mail: required, valid format
if ($email === "") {
    $errors["email"] = "E-mail is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Invalid e-mail format.";
}

// Website: optional, but if it is written it must be a valid URL
if ($website !== "" && !filter_var($website, FILTER_VALIDATE_URL)) {
    $errors["website"] = "Invalid URL (example: https://www.aiub.edu).";
}

// Comment: optional, maximum 200 characters
if (strlen($comment) > 200) {
    $errors["comment"] = "Comment must be 200 characters or less.";
}

// Gender: required, and must be one of the real options
if ($gender === "") {
    $errors["gender"] = "Please select your gender.";
} elseif (!in_array($gender, ["Female", "Male", "Other"], true)) {
    $errors["gender"] = "Invalid gender value.";
}

// ---- STEP 4: RESULT ----
if (count($errors) == 0) {
    // No errors: Post / Redirect / Get
    header(
        "Location: success.php?name=" . urlencode($name) .
        "&email=" . urlencode($email) .
        "&website=" . urlencode($website) .
        "&comment=" . urlencode($comment) .
        "&gender=" . urlencode($gender)
    );
    exit();
}

// Errors found: show the form again with the errors and the old values (sticky form)
$old = [
    "name"    => $name,
    "email"   => $email,
    "website" => $website,
    "comment" => $comment,
    "gender"  => $gender
];
include "index.php";
