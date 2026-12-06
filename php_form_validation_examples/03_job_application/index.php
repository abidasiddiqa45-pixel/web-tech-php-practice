<?php
require_once "config.php";
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Job Application</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Job Application</h2>
<p><span class="error">* required field</span></p>
<!-- enctype is needed, or the file is never sent -->
<form action="process.php" method="POST" enctype="multipart/form-data">
    <label>Full name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["name"] ?? ""; ?></span><br><br>

    <label>E-mail:</label>
    <input type="text" name="email" value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["email"] ?? ""; ?></span><br><br>

    <label>Mobile (01XXXXXXXXX):</label>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($old["phone"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["phone"] ?? ""; ?></span><br><br>

    <label>Position:</label>
    <select name="position">
        <option value="">Select position</option>
        <?php foreach ($positions as $p) { ?>
        <option value="<?php echo htmlspecialchars($p); ?>"
            <?php if (($old["position"] ?? "") === $p) echo "selected"; ?>><?php echo htmlspecialchars($p); ?></option>
        <?php } ?>
    </select>
    <span class="error">* <?php echo $errors["position"] ?? ""; ?></span><br><br>

    <label>Portfolio link:</label>
    <input type="text" name="portfolio" value="<?php echo htmlspecialchars($old["portfolio"] ?? ""); ?>">
    <span class="error"><?php echo $errors["portfolio"] ?? ""; ?></span><br><br>

    <label>CV (PDF, max 2 MB):</label>
    <input type="file" name="cv">
    <span class="error">* <?php echo $errors["cv"] ?? ""; ?></span><br><br>
    <small>A file field cannot be sticky: choose the file again after an error.</small><br><br>

    <input type="submit" value="Apply">
</form>
<p><a href="../">Back to menu</a></p>
</body>
</html>
