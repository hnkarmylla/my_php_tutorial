<?php
// ===================================================
// TUTORIAL #11: Continue & Break
// - 'continue' skips the rest of the current loop iteration.
// - 'break' exits the loop entirely.
// ===================================================

$products = [
    ['name' => 'ayam', 'price' => 20],
    ['name' => 'ikan', 'price' => 10],
    ['name' => 'sayur', 'price' => 15],
    ['name' => 'ikan talapia', 'price' => 5],
    ['name' => 'daging', 'price' => 30]
];

foreach ($products as $product) {
    // Skip 'green shell'
    if ($product['name'] === 'green shell') {
        continue;
    }

    // Stop loop if price reaches 30
    if ($product['price'] === 30) {
        break;
    }

    echo $product['name'] . ' - ' . $product['price'] . '<br />';
}
