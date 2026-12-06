<?php
require_once "Registration.php";
$id = $_GET["id"] ?? "";
// load the object back from the file (the URL can be edited, so check it)
$registration = (is_string($id) && preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $id))
              ? Registration::findById($id) : null;
if ($registration === null) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Registered</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Registration successful</h2>
<p><strong>Name:</strong> <?php echo htmlspecialchars($registration->name); ?></p>
<p><strong>Student ID:</strong> <?php echo htmlspecialchars($registration->studentId); ?></p>
<p><strong>E-mail:</strong> <?php echo htmlspecialchars($registration->email); ?></p>
<p><strong>Department:</strong> <?php echo htmlspecialchars($registration->department); ?></p>
<p><strong>Registered at:</strong> <?php echo htmlspecialchars($registration->createdAt); ?></p>
<a href="index.php">Register another student</a>
</body>
</html>
