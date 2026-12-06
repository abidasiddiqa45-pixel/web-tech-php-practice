<?php
// success.php - the page the user sees after valid data (read with $_GET)
$name    = $_GET["name"] ?? "";
$email   = $_GET["email"] ?? "";
$website = $_GET["website"] ?? "";
$comment = $_GET["comment"] ?? "";
$gender  = $_GET["gender"] ?? "";
// $_REQUEST holds GET + POST (+ cookie) data together
$request_name = $_REQUEST["name"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
<title>Thank You</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Thank you for your feedback!</h2>
<p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
<p><strong>E-mail:</strong> <?php echo htmlspecialchars($email); ?></p>
<p><strong>Website:</strong> <?php echo htmlspecialchars($website); ?></p>
<p><strong>Comment:</strong> <?php echo nl2br(htmlspecialchars($comment)); ?></p>
<p><strong>Gender:</strong> <?php echo htmlspecialchars($gender); ?></p>
<p><strong>Name read with $_REQUEST:</strong> <?php echo htmlspecialchars($request_name); ?></p>
<a href="index.php">Send Another Feedback</a>
</body>
</html>
