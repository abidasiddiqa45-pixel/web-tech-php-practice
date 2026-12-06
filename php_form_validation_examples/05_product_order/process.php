<?php
// process.php - validates numbers, date and checkbox array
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

// ---- STEP 2: COLLECT ----
$customer      = test_input($_POST["customer"] ?? "");
$product       = test_input($_POST["product"] ?? "");
$qty_text      = test_input($_POST["qty"] ?? "");
$discount_text = test_input($_POST["discount"] ?? "");
$delivery      = test_input($_POST["delivery"] ?? "");
$payment       = test_input($_POST["payment"] ?? "");

// checkboxes arrive as an array (name="extras[]"); keep only text values
$chosen_extras = [];
if (isset($_POST["extras"]) && is_array($_POST["extras"])) {
    foreach ($_POST["extras"] as $e) {
        $chosen_extras[] = test_input($e);
    }
}

// ---- STEP 3: VALIDATE ----
if ($customer === "") {
    $errors["customer"] = "Customer name is required.";
} elseif (!preg_match("/^[a-zA-Z' .-]+$/", $customer)) {
    $errors["customer"] = "Name can contain letters and spaces only.";
}

if ($product === "") {
    $errors["product"] = "Please select a product.";
} elseif (!isset($products[$product])) {
    $errors["product"] = "Invalid product.";
}

// Quantity: a whole number between 1 and 20
$qty = filter_var(
    $qty_text,
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1, "max_range" => 20]]
);
if ($qty_text === "") {
    $errors["qty"] = "Quantity is required.";
} elseif ($qty === false) {
    $errors["qty"] = "Quantity must be a whole number from 1 to 20.";
}

// Discount: optional decimal number between 0 and 50
$discount = 0;
if ($discount_text !== "") {
    $discount = filter_var($discount_text, FILTER_VALIDATE_FLOAT);
    if ($discount === false) {
        $errors["discount"] = "Discount must be a number (example 7.5).";
    } elseif ($discount < 0 || $discount > 50) {
        $errors["discount"] = "Discount must be between 0 and 50.";
    }
}

// Delivery date: real date, written as YYYY-MM-DD, from tomorrow up to 30 days
if ($delivery === "") {
    $errors["delivery"] = "Delivery date is required.";
} else {
    $date = DateTime::createFromFormat("Y-m-d", $delivery);
    if ($date === false || $date->format("Y-m-d") !== $delivery) {
        $errors["delivery"] = "Invalid date. Use YYYY-MM-DD.";
    } else {
        $date->setTime(0, 0);
        $today = new DateTime("today");
        $last  = new DateTime("today");
        $last->modify("+30 days");
        if ($date <= $today) {
            $errors["delivery"] = "Delivery date must be after today.";
        } elseif ($date > $last) {
            $errors["delivery"] = "Delivery must be within 30 days.";
        }
    }
}

// Extras: every ticked box must be a real extra
foreach ($chosen_extras as $e) {
    if (!isset($extras[$e])) {
        $errors["extras"] = "Invalid extra selected.";
    }
}

if ($payment === "") {
    $errors["payment"] = "Please select a payment method.";
} elseif (!in_array($payment, $payments, true)) {
    $errors["payment"] = "Invalid payment method.";
}

// ---- STEP 4: RESULT ----
if (count($errors) == 0) {
    header("Location: success.php?" . http_build_query([
        "customer" => $customer, "product" => $product, "qty" => $qty,
        "discount" => $discount, "delivery" => $delivery,
        "extras"   => $chosen_extras, "payment" => $payment
    ]));
    exit();
}

$old = [
    "customer" => $customer, "product" => $product, "qty" => $qty_text,
    "discount" => $discount_text, "delivery" => $delivery,
    "extras" => $chosen_extras, "payment" => $payment
];
include "index.php";
