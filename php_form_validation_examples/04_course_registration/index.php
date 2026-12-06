<?php
require_once "config.php";
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Course Registration</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Course Registration</h2>
<p><span class="error">* required field</span></p>
<form action="process.php" method="POST">
    <label>Student name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["name"] ?? ""; ?></span><br><br>

    <label>Student ID (22-12345-1):</label>
    <input type="text" name="student_id" value="<?php echo htmlspecialchars($old["student_id"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["student_id"] ?? ""; ?></span><br><br>

    <label>E-mail:</label>
    <input type="text" name="email" value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["email"] ?? ""; ?></span><br><br>

    <label>Department:</label>
    <select name="department">
        <option value="">Select department</option>
        <?php foreach ($departments as $d) { ?>
        <option value="<?php echo htmlspecialchars($d); ?>"
            <?php if (($old["department"] ?? "") === $d) echo "selected"; ?>><?php echo htmlspecialchars($d); ?></option>
        <?php } ?>
    </select>
    <span class="error">* <?php echo $errors["department"] ?? ""; ?></span><br><br>

    <input type="checkbox" name="terms" value="yes"
        <?php if (($old["terms"] ?? "") === "yes") echo "checked"; ?>> I accept the terms
    <span class="error">* <?php echo $errors["terms"] ?? ""; ?></span><br><br>

    <input type="submit" value="Register">
</form>
<p><a href="../">Back to menu</a></p>
</body>
</html>
