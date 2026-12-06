<?php
$keys = ["PHP_SELF", "SERVER_NAME", "HTTP_HOST", "HTTP_REFERER", "HTTP_USER_AGENT", "REQUEST_METHOD"];
echo "<table border='1' cellpadding='5'>";
foreach ($keys as $k) {
    echo "<tr><td>$k</td><td>" . htmlspecialchars($_SERVER[$k] ?? "(not sent)") . "</td></tr>";
}
echo "</table>";
