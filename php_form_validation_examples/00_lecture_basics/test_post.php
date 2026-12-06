<form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
Name: <input type="text" name="fname">
<input type="submit">
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") { // runs only after Submit
    $name = $_POST['fname'] ?? ""; // $_REQUEST['fname'] gives the same result
    if (empty($name)) {
        echo "Name is empty";
    } else {
        echo htmlspecialchars($name);
    }
}
