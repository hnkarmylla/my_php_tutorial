<?php
// ===================================================
// TUTORIAL #12: Functions
// - Defined using 'function functionName()'.
// - Arguments allow input; default values can be set.
// - 'return' returns data back to where it was called.
// ===================================================

function sayHello($name = 'shaun', $time = 'morning')
{
    echo "Good $time, $name!";
}

// sayHello('mario', 'night');

function formatProduct($product)
{
    return "{$product['name']} costs £{$product['price']} to buy";
}

$formatted = formatProduct(['name' => 'gold star', 'price' => 20]);
echo $formatted;
