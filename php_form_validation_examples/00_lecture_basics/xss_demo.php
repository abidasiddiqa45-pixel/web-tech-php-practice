<form method="post">
Name: <input type="text" name="name" size="40" value="<script>alert('Hacked')</script>">
<input type="submit">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"] ?? "";
    echo "<h3>Escaped (SAFE): shown as harmless text</h3>";
    echo htmlspecialchars($name);
    // Unsafe version, for teaching only: echo $name;  <- the browser would RUN the script
}
