<?php
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Guestbook</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Department Guestbook</h2>
<p><span class="error">* required field</span></p>
<form action="process.php" method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["name"] ?? ""; ?></span><br><br>

    <label>Rating:</label>
    <?php for ($i = 1; $i <= 5; $i++) { ?>
    <input type="radio" name="rating" value="<?php echo $i; ?>"
        <?php if (($old["rating"] ?? "") === (string) $i) echo "checked"; ?>> <?php echo $i; ?>
    <?php } ?>
    <span class="error">* <?php echo $errors["rating"] ?? ""; ?></span><br><br>

    <label>Comment:</label><br>
    <textarea name="comment" rows="5" cols="40"><?php echo htmlspecialchars($old["comment"] ?? ""); ?></textarea>
    <span class="error">* <?php echo $errors["comment"] ?? ""; ?></span><br><br>

    <!-- HONEYPOT: humans never see this field. Robots fill it. -->
    <div style="display:none">
        <label>Leave this empty:</label>
        <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
    </div>

    <input type="submit" value="Post Comment">
</form>
<p><a href="success.php">See all comments</a> | <a href="../">Back to menu</a></p>
</body>
</html>
