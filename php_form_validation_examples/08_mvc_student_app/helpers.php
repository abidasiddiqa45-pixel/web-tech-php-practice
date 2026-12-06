<?php
// helpers.php - two small helper functions used everywhere

// e() = escape for HTML output
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// url() = build a link to an action: url("show", ["id" => 2]) -> index.php?action=show&id=2
function url($action, $params = []) {
    return "index.php?" . http_build_query(array_merge(["action" => $action], $params));
}
