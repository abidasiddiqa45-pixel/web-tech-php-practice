<?php
$username = $_GET["username"] ?? "";
if (!is_string($username)) $username = "";
$keys = ["REQUEST_METHOD", "SERVER_NAME", "HTTP_HOST", "PHP_SELF", "HTTP_REFERER", "HTTP_USER_AGENT", "REMOTE_ADDR"];
?>
<!DOCTYPE html>
<html>
<head>
<title>Account Requested</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Account request saved</h2>
<p>Username: <strong><?php echo htmlspecialchars($username); ?></strong></p>
<p>The password was saved as a hash (see <code>data/accounts.txt</code>), not as plain text.</p>

<h3>$_SERVER values</h3>
<p>REQUEST_METHOD is GET here because process.php redirected the browser.
Values sent by the browser can be faked, so they are escaped.</p>
<table>
<?php foreach ($keys as $k) { ?>
    <tr>
        <td><?php echo $k; ?></td>
        <td><?php echo htmlspecialchars($_SERVER[$k] ?? "(not sent)"); ?></td>
    </tr>
<?php } ?>
</table>
<p><a href="index.php">New request</a></p>
</body>
</html>
