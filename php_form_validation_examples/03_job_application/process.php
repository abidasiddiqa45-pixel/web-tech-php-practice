<?php
// process.php - validates the application and the uploaded CV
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

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$errors = [];

// If the whole request is bigger than post_max_size, PHP leaves $_POST and $_FILES empty.
if (empty($_POST) && empty($_FILES) && ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0) {
    $errors["cv"] = "The upload is too big for the server.";
}

// ---- STEP 2: COLLECT ----
$name      = test_input($_POST["name"] ?? "");
$email     = test_input($_POST["email"] ?? "");
$phone     = test_input($_POST["phone"] ?? "");
$position  = test_input($_POST["position"] ?? "");
$portfolio = test_input($_POST["portfolio"] ?? "");
$cv        = $_FILES["cv"] ?? null;

// ---- STEP 3: VALIDATE ----
if ($name === "") {
    $errors["name"] = "Name is required.";
} elseif (!preg_match("/^[a-zA-Z' .-]+$/", $name)) {
    $errors["name"] = "Name can contain letters, spaces, dot, hyphen and apostrophe only.";
}

if ($email === "") {
    $errors["email"] = "E-mail is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Invalid e-mail format.";
}

// Bangladeshi mobile number: 01 + (3 to 9) + 8 digits
if ($phone === "") {
    $errors["phone"] = "Mobile number is required.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] = "Use the format 01XXXXXXXXX (11 digits).";
}

if ($position === "") {
    $errors["position"] = "Please select a position.";
} elseif (!in_array($position, $positions, true)) {
    $errors["position"] = "Invalid position.";
}

if ($portfolio !== "" && !filter_var($portfolio, FILTER_VALIDATE_URL)) {
    $errors["portfolio"] = "Invalid URL (example: https://example.com).";
}

// The uploaded file: check the error code, the extension, the size and the real type
$upload_messages = [
    UPLOAD_ERR_INI_SIZE   => "The file is bigger than the server limit.",
    UPLOAD_ERR_FORM_SIZE  => "The file is too big.",
    UPLOAD_ERR_PARTIAL    => "The file was only partly uploaded. Try again.",
    UPLOAD_ERR_NO_TMP_DIR => "The server has no temporary folder.",
    UPLOAD_ERR_CANT_WRITE => "The server could not save the file.",
    UPLOAD_ERR_EXTENSION  => "A server extension stopped the upload."
];

if (!isset($errors["cv"])) {
    if ($cv === null || $cv["error"] == UPLOAD_ERR_NO_FILE) {
        $errors["cv"] = "Please upload your CV.";
    } elseif ($cv["error"] != UPLOAD_ERR_OK) {
        $errors["cv"] = $upload_messages[$cv["error"]] ?? "Upload failed.";
    } else {
        $extension = strtolower(pathinfo($cv["name"], PATHINFO_EXTENSION));
        if ($extension != "pdf") {
            $errors["cv"] = "Only PDF files are allowed.";
        } elseif ($cv["size"] > 2 * 1024 * 1024) {
            $errors["cv"] = "File size must be 2 MB or less.";
        } elseif (mime_content_type($cv["tmp_name"]) != "application/pdf") {
            // the extension can be faked, so look inside the file too
            $errors["cv"] = "This file is not a real PDF.";
        }
    }
}

// ---- STEP 4: RESULT ----
if (count($errors) == 0) {
    // our own file name: never trust the name sent by the user
    $new_name = time() . "_" . bin2hex(random_bytes(4)) . ".pdf";
    $folder = __DIR__ . "/uploads/";
    if (!is_dir($folder)) mkdir($folder, 0777, true);

    if (move_uploaded_file($cv["tmp_name"], $folder . $new_name)) {
        $dir = __DIR__ . "/data/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $row = [
            "name" => $name, "email" => $email, "phone" => $phone,
            "position" => $position, "portfolio" => $portfolio,
            "cv" => $new_name, "created" => date("Y-m-d H:i:s")
        ];
        file_put_contents($dir . "applications.txt", json_encode($row) . PHP_EOL, FILE_APPEND | LOCK_EX);

        header("Location: success.php?" . http_build_query([
            "name" => $name, "position" => $position, "file" => $new_name
        ]));
        exit();
    }
    $errors["cv"] = "The server could not save the file. Check the uploads folder.";
}

$old = [
    "name" => $name, "email" => $email, "phone" => $phone,
    "position" => $position, "portfolio" => $portfolio
];
include "index.php";
