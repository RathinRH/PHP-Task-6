<?php

// ===============================
// Multidimensional Indexed Array
// ===============================

$details = array(
    array("john", "bangalore", 25, "male"),
    array("emma", "mumbai", 23, "female")
);

// Add one more array
$details[] = array("ash", "tokyo", 20, "male");

// Delete first array item (0th index)
array_shift($details);

echo "<b>Only Cities:</b><br>";
foreach ($details as $value) {
    echo $value[1] . "<br>";
}

echo "<br><b>Last Array in Multidimensional Indexed Array:</b><br>";
print_r($details[count($details) - 1]);

echo "<hr>";

// ===============================
// Multidimensional Associative Array
// ===============================

$product_details = array(
    array(
        "product_name" => "mobile",
        "price" => 15000,
        "date" => "01-01-2024",
        "address" => "bangalore"
    ),
    array(
        "product_name" => "laptop",
        "price" => 50000,
        "date" => "05-01-2024",
        "address" => "mumbai"
    )
);

// Add one more array
$product_details[] = array(
    "product_name" => "tv",
    "price" => 2000,
    "date" => "06-01-2024",
    "address" => "hubli"
);

// Delete first array item
array_shift($product_details);

// Display product_name of date = 06-01-2024
echo "<b>Product with date 06-01-2024:</b><br>";
foreach ($product_details as $product) {
    if ($product["date"] == "06-01-2024") {
        echo $product["product_name"] . "<br>";
    }
}

// Display last array list
echo "<br><b>Last Product Details:</b><br>";
print_r($product_details[count($product_details) - 1]);

?>
