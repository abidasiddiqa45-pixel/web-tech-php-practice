<?php
$tests = [
    ["rahim@example.com",       FILTER_VALIDATE_EMAIL, "EMAIL"],
    ["rahim@",                  FILTER_VALIDATE_EMAIL, "EMAIL"],
    ["https://www.aiub.edu",    FILTER_VALIDATE_URL,   "URL"],
    ["21",                      FILTER_VALIDATE_INT,   "INT"],
    ["21.5",                    FILTER_VALIDATE_INT,   "INT"],
    ["0",                       FILTER_VALIDATE_INT,   "INT (0 is falsy! compare with === false)"],
    ["3.75",                    FILTER_VALIDATE_FLOAT, "FLOAT"],
    ["192.168.0.1",             FILTER_VALIDATE_IP,    "IP"],
];
echo "<table border='1' cellpadding='5'><tr><th>Value</th><th>Filter</th><th>Result</th></tr>";
foreach ($tests as [$value, $filter, $label]) {
    echo "<tr><td>" . htmlspecialchars($value) . "</td><td>$label</td><td><pre>";
    var_dump(filter_var($value, $filter));
    echo "</pre></td></tr>";
}
echo "</table>";
