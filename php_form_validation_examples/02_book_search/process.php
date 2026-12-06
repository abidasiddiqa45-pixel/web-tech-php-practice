<?php
// process.php - validates the search (data comes with GET)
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

// Opened with no search data at all: show the form.
if (!isset($_GET["keyword"])) {
    header("Location: index.php");
    exit();
}

$errors = [];

// ---- STEP 2: COLLECT ----
$keyword  = test_input($_GET["keyword"] ?? "");
$category = test_input($_GET["category"] ?? "All");
$year     = test_input($_GET["year"] ?? "");

// ---- STEP 3: VALIDATE ----
// Keyword: required, 2 to 30 characters, letters, numbers and spaces only
if ($keyword === "") {
    $errors["keyword"] = "Keyword is required.";
} elseif (strlen($keyword) < 2 || strlen($keyword) > 30) {
    $errors["keyword"] = "Keyword must be 2 to 30 characters.";
} elseif (!preg_match("/^[a-zA-Z0-9 ]+$/", $keyword)) {
    $errors["keyword"] = "Only letters, numbers and spaces allowed.";
}

// Category: must be one of the allowed values (a link can be edited by anyone!)
if (!in_array($category, $categories, true)) {
    $errors["category"] = "Invalid category.";
}

// Year: optional, but if it is written it must be a whole number in a range
if ($year !== "") {
    $options = ["options" => ["min_range" => 1990, "max_range" => $this_year]];
    if (filter_var($year, FILTER_VALIDATE_INT, $options) === false) {
        $errors["year"] = "Year must be a whole number from 1990 to $this_year.";
    }
}

// ---- STEP 4: RESULT ----
if (count($errors) == 0) {
    header("Location: success.php?" . http_build_query([
        "keyword"  => $keyword,
        "category" => $category,
        "year"     => $year,
        "page"     => 1
    ]));
    exit();
}

$old = ["keyword" => $keyword, "category" => $category, "year" => $year];
include "index.php";
