<?php
require_once "config.php";
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Staff Account Request</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Staff Account Request</h2>
<p><span class="error">* required field</span></p>
<form action="process.php" method="POST">
    <label>Username:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($old["username"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["username"] ?? ""; ?></span><br><br>

    <label>E-mail:</label>
    <input type="text" name="email" value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["email"] ?? ""; ?></span><br><br>

    <!-- passwords are NEVER printed back into the form -->
    <label>Password:</label>
    <input type="password" name="password" value="">
    <span class="error">* <?php echo $errors["password"] ?? ""; ?></span><br><br>

    <label>Confirm password:</label>
    <input type="password" name="confirm_password" value="">
    <span class="error">* <?php echo $errors["confirm_password"] ?? ""; ?></span><br><br>

    <label>Role:</label>
    <select name="role">
        <option value="">Select role</option>
        <?php foreach ($roles as $r) { ?>
        <option value="<?php echo htmlspecialchars($r); ?>"
            <?php if (($old["role"] ?? "") === $r) echo "selected"; ?>><?php echo htmlspecialchars($r); ?></option>
        <?php } ?>
    </select>
    <span class="error">* <?php echo $errors["role"] ?? ""; ?></span><br><br>

    <label>Office IP (IPv4):</label>
    <input type="text" name="ip" value="<?php echo htmlspecialchars($old["ip"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["ip"] ?? ""; ?></span><br><br>

    <input type="submit" value="Request Account">
</form>
<p><a href="../">Back to menu</a></p>
</body>
</html>
