<?php
require_once "config.php";
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Library Book Search</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Library Book Search (GET)</h2>
<p><span class="error">* required field</span></p>
<form action="process.php" method="GET">
    <label>Keyword:</label>
    <input type="text" name="keyword" value="<?php echo htmlspecialchars($old["keyword"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["keyword"] ?? ""; ?></span>
    <br><br>

    <label>Category:</label>
    <select name="category">
        <?php foreach ($categories as $c) { ?>
        <option value="<?php echo htmlspecialchars($c); ?>"
            <?php if (($old["category"] ?? "All") === $c) echo "selected"; ?>><?php echo htmlspecialchars($c); ?></option>
        <?php } ?>
    </select>
    <span class="error"><?php echo $errors["category"] ?? ""; ?></span>
    <br><br>

    <label>Year (1990-<?php echo $this_year; ?>):</label>
    <input type="text" name="year" size="6" value="<?php echo htmlspecialchars($old["year"] ?? ""); ?>">
    <span class="error"><?php echo $errors["year"] ?? ""; ?></span>
    <br><br>

    <input type="submit" value="Search">
</form>

<h3>Quick links ($_GET with a link)</h3>
<a href="process.php?keyword=PHP">PHP</a> |
<a href="process.php?keyword=MySQL&category=Database">MySQL (Database)</a> |
<a href="process.php?keyword=Python&category=AI">Python (AI)</a>
<p><a href="../">Back to menu</a></p>
</body>
</html>
