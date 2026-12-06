<?php
// success.php - the URL can be edited, so check again and RECALCULATE the total.
require_once "config.php";

$bad = false;
$customer = $_GET["customer"] ?? "";
$product  = $_GET["product"] ?? "";
$delivery = $_GET["delivery"] ?? "";
$payment  = $_GET["payment"] ?? "";
if (!is_string($customer) || !is_string($product) || !is_string($delivery) || !is_string($payment)) $bad = true;

if (!$bad && !isset($products[$product])) $bad = true;
if (!$bad && !in_array($payment, $payments, true)) $bad = true;

$qty = filter_var($_GET["qty"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 20]]);
if ($qty === false) $bad = true;

$discount = filter_var($_GET["discount"] ?? 0, FILTER_VALIDATE_FLOAT);
if ($discount === false || $discount < 0 || $discount > 50) $bad = true;

$chosen = $_GET["extras"] ?? [];
if (!is_array($chosen)) $chosen = [];
foreach ($chosen as $e) {
    if (!is_string($e) || !isset($extras[$e])) $bad = true;
}

if ($bad) {
    header("Location: index.php");
    exit();
}

list($sub, $after, $extra_total, $total) = calc_total($products, $extras, $product, $qty, $discount, $chosen);
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Summary</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Order summary</h2>
<p><strong>Customer:</strong> <?php echo htmlspecialchars($customer); ?></p>
<p><strong>Product:</strong> <?php echo htmlspecialchars($product); ?> x <?php echo $qty; ?>
   (Tk <?php echo number_format($products[$product]); ?> each)</p>
<p><strong>Delivery date:</strong> <?php echo htmlspecialchars($delivery); ?></p>
<p><strong>Payment:</strong> <?php echo htmlspecialchars($payment); ?></p>
<p><strong>Extras:</strong> <?php echo count($chosen) ? htmlspecialchars(implode(", ", $chosen)) : "none"; ?></p>
<table>
    <tr><td>Subtotal</td><td>Tk <?php echo number_format($sub, 2); ?></td></tr>
    <tr><td>After <?php echo $discount; ?>% discount</td><td>Tk <?php echo number_format($after, 2); ?></td></tr>
    <tr><td>Extras</td><td>Tk <?php echo number_format($extra_total, 2); ?></td></tr>
    <tr><th>Total</th><th>Tk <?php echo number_format($total, 2); ?></th></tr>
</table>
<p><a href="index.php">New order</a></p>
</body>
</html>
