<?php
$x = 75;
$y = 25;
function addition() {
    $GLOBALS['z'] = $GLOBALS['x'] + $GLOBALS['y']; // z is made inside the function but is global
}
addition();
echo $z; // 100
