<?php
header("Content-Type: text/html; charset=UTF-8");
$entries = [];
$file = __DIR__ . "/data/guestbook.txt";
if (file_exists($file)) {
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $row = json_decode($line, true);
        if (is_array($row)) $entries[] = $row;
    }
}
$entries = array_reverse($entries); // newest first
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Guestbook Comments</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Thank you! Comments so far</h2>
<?php if (count($entries) == 0) { ?>
    <p>No comments yet.</p>
<?php } ?>
<?php foreach ($entries as $e) { ?>
    <div style="border:1px solid #ccc; padding:8px; margin-bottom:8px;">
        <strong><?php echo htmlspecialchars($e["name"] ?? ""); ?></strong>
        &mdash; rating <?php echo (int) ($e["rating"] ?? 0); ?>/5
        <small>(<?php echo htmlspecialchars($e["time"] ?? ""); ?>)</small>
        <!-- escape FIRST, then add line breaks -->
        <p><?php echo nl2br(htmlspecialchars($e["comment"] ?? "")); ?></p>
    </div>
<?php } ?>
<a href="index.php">Write another comment</a>
</body>
</html>
