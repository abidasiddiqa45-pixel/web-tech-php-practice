<?php
require_once "config.php";
$name     = $_GET["name"] ?? "";
$position = $_GET["position"] ?? "";
$file     = $_GET["file"] ?? "";

// the URL can be edited: check the file name pattern and that the file exists
$file_ok = is_string($file)
        && preg_match("/^[0-9]+_[a-f0-9]{8}\.pdf$/", $file)
        && file_exists(__DIR__ . "/uploads/" . $file);
?>
<!DOCTYPE html>
<html>
<head>
<title>Application Received</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Application received</h2>
<p><strong>Name:</strong> <?php echo htmlspecialchars(is_string($name) ? $name : ""); ?></p>
<p><strong>Position:</strong> <?php echo htmlspecialchars(is_string($position) ? $position : ""); ?></p>
<?php if ($file_ok) { ?>
<p><strong>CV:</strong> <a href="uploads/<?php echo htmlspecialchars($file); ?>">Open uploaded CV</a></p>
<?php } ?>
<a href="index.php">New application</a>
</body>
</html>
