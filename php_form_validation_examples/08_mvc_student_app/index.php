<?php
// index.php - FRONT CONTROLLER (router).
// Every request comes here first. It decides which controller method runs.
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/models/StudentModel.php";
require_once __DIR__ . "/controllers/StudentController.php";

$controller = new StudentController(new StudentModel());

// ?action=... tells what the user wants. This table lists the ONLY allowed actions.
// Reading actions use GET, changing actions use POST.
$routes = [
    "GET" => [
        "index"  => "index",
        "create" => "create",
        "show"   => "show",
        "edit"   => "edit"
    ],
    "POST" => [
        "store"  => "store",
        "update" => "update",
        "delete" => "delete"
    ]
];

$method = $_SERVER["REQUEST_METHOD"];
$action = $_GET["action"] ?? "index";

if (is_string($action) && isset($routes[$method][$action])) {
    $controller->{$routes[$method][$action]}();
} else {
    $controller->notFound();
}
