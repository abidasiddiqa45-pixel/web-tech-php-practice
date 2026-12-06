<?php
require_once "config.php";
$errors = $errors ?? [];
$old = $old ?? [];
$old_extras = $old["extras"] ?? [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Product Order</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Product Order</h2>
<p><span class="error">* required field</span></p>
<form action="process.php" method="POST">
    <label>Customer name:</label>
    <input type="text" name="customer" value="<?php echo htmlspecialchars($old["customer"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["customer"] ?? ""; ?></span><br><br>

    <label>Product:</label>
    <select name="product">
        <option value="">Select product</option>
        <?php foreach ($products as $p => $price) { ?>
        <option value="<?php echo htmlspecialchars($p); ?>"
            <?php if (($old["product"] ?? "") === $p) echo "selected"; ?>><?php echo htmlspecialchars($p); ?> (Tk <?php echo $price; ?>)</option>
        <?php } ?>
    </select>
    <span class="error">* <?php echo $errors["product"] ?? ""; ?></span><br><br>

    <!-- type=text on purpose, so the server check can be tested -->
    <label>Quantity (1-20):</label>
    <input type="text" name="qty" size="6" value="<?php echo htmlspecialchars($old["qty"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["qty"] ?? ""; ?></span><br><br>

    <label>Discount % (0-50):</label>
    <input type="text" name="discount" size="6" value="<?php echo htmlspecialchars($old["discount"] ?? ""); ?>">
    <span class="error"><?php echo $errors["discount"] ?? ""; ?></span><br><br>

    <label>Delivery date (YYYY-MM-DD):</label>
    <input type="text" name="delivery" size="12" value="<?php echo htmlspecialchars($old["delivery"] ?? ""); ?>">
    <span class="error">* <?php echo $errors["delivery"] ?? ""; ?></span><br><br>

    <label>Extras:</label>
    <?php foreach ($extras as $e => $price) { ?>
    <input type="checkbox" name="extras[]" value="<?php echo htmlspecialchars($e); ?>"
        <?php if (in_array($e, $old_extras, true)) echo "checked"; ?>> <?php echo htmlspecialchars($e); ?> (Tk <?php echo $price; ?>)
    <?php } ?>
    <span class="error"><?php echo $errors["extras"] ?? ""; ?></span><br><br>

    <label>Payment:</label>
    <?php foreach ($payments as $p) { ?>
    <input type="radio" name="payment" value="<?php echo htmlspecialchars($p); ?>"
        <?php if (($old["payment"] ?? "") === $p) echo "checked"; ?>> <?php echo htmlspecialchars($p); ?>
    <?php } ?>
    <span class="error">* <?php echo $errors["payment"] ?? ""; ?></span><br><br>

    <input type="submit" value="Place Order">
</form>
<p><a href="../">Back to menu</a></p>
</body>
</html>
