<?php
$products = ["Laptop Bag" => 1500, "Wireless Mouse" => 600, "Keyboard" => 1200, "USB Drive 32GB" => 450];
$extras   = ["Gift Wrap" => 50, "Express Delivery" => 120, "Extra Warranty" => 300];
$payments = ["Cash on Delivery", "bKash", "Card"];

// returns [subtotal, after discount, extras total, grand total]
function calc_total($products, $extras, $product, $qty, $discount, $chosen) {
    $sub   = $products[$product] * $qty;
    $after = $sub - ($sub * $discount / 100);
    $extra = 0;
    foreach ($chosen as $e) {
        $extra += $extras[$e];
    }
    return [$sub, $after, $extra, $after + $extra];
}
