<?php
// index.php - shows the form.
// When process.php finds errors it includes this file again,
// so $errors and $old are filled. On the first visit they are empty.
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Feedback Form</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Feedback Form</h2>
<p><span class="error">* required field</span></p>
<form action="process.php" method="POST">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($old["name"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["name"] ?? ""; ?></span>
    <br><br>

    <label>E-mail:</label>
    <input type="text" name="email" value="<?php echo htmlspecialchars($old["email"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["email"] ?? ""; ?></span>
    <br><br>

    <label>Website:</label>
    <input type="text" name="website" value="<?php echo htmlspecialchars($old["website"] ?? ""); ?>">
    <span class="error"><?php echo $errors["website"] ?? ""; ?></span>
    <br><br>

    <label>Comment:</label>
    <br>
    <textarea name="comment" rows="5" cols="40"><?php echo htmlspecialchars($old["comment"] ?? ""); ?></textarea>
    <span class="error"><?php echo $errors["comment"] ?? ""; ?></span>
    <br><br>

    <label>Gender:</label>
    <input type="radio" name="gender" value="Female"
        <?php if (($old["gender"] ?? "") == "Female") echo "checked"; ?>> Female
    <input type="radio" name="gender" value="Male"
        <?php if (($old["gender"] ?? "") == "Male") echo "checked"; ?>> Male
    <input type="radio" name="gender" value="Other"
        <?php if (($old["gender"] ?? "") == "Other") echo "checked"; ?>> Other
    <span class="error">* <?php echo $errors["gender"] ?? ""; ?></span>
    <br><br>

    <input type="submit" value="Send Feedback">
</form>
</body>
</html>
