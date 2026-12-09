
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>

    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php

    // Exercise 1
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    echo "<h2>Exercise 1</h2>";
    echo "<ul>";

    foreach ($categories as $category) {
        echo "<li>$category</li>";
    }

    echo "</ul>";


    // Exercise 2
    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    echo "<h2>Exercise 2</h2>";
    echo "<ul>";
    echo "<li>Name: {$product['name']}</li>";
    echo "<li>Price: Rs. {$product['price']}</li>";
    echo "<li>Stock: {$product['stock']}</li>";
    echo "</ul>";


    // Exercise 3
    $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Speaker", "category"=>"Audio", "price"=>5000, "stock"=>14],
        ["id"=>104, "name"=>"CPU", "category"=>"CPU", "price"=>8000, "stock"=>8],
        ["id"=>105, "name"=>"Printer", "category"=>"Accessories", "price"=>30000, "stock"=>18]
    ];

    echo "<h2>Exercise 3</h2>";
    echo "<ul>";

    foreach ($products as $item) {
        echo "<li>{$item['name']}</li>";
    }

    echo "</ul>";


    // Exercise 4
    echo "<h2>Exercise 4</h2>";
    echo "<ul>";

    foreach ($products as $item) {
        echo "<li>Name: {$item['name']}<br>";
        echo "Category: {$item['category']}<br>";
        echo "Price: Rs. {$item['price']}<br>";
        echo "Stock: {$item['stock']}</li>";
    }

    echo "</ul>";


    // Exercise 5
    $expensiveProducts = array_filter($products, function($item) {
        return $item['price'] > 500;
    });

    echo "<h2>Exercise 5</h2>";
    echo "<ul>";

    foreach ($expensiveProducts as $item) {
        echo "<li>{$item['name']} - Rs. {$item['price']}</li>";
    }

    echo "</ul>";


    // Exercise 6
    $lowStock = array_filter($products, function($item) {
        return $item['stock'] < 10;
    });

    echo "<h2>Exercise 6</h2>";
    echo "<ul>";

    foreach ($lowStock as $item) {
        echo "<li>{$item['name']} - Stock: {$item['stock']}</li>";
    }

    echo "</ul>";


    // Exercise 7
    $productNames = array_map(function($item) {
        return $item['name'];
    }, $products);

    echo "<h2>Exercise 7</h2>";
    echo "<ul>";

    foreach ($productNames as $name) {
        echo "<li>$name</li>";
    }

    echo "</ul>";


    // Exercise 8
    $productDetails = array_map(function($item) {
        return $item['name'] . " - Rs. " . $item['price'];
    }, $products);

    echo "<h2>Exercise 8</h2>";
    echo "<ul>";

    foreach ($productDetails as $details) {
        echo "<li>$details</li>";
    }

    echo "</ul>";


    // Exercise 9
    $totalValue = array_reduce($products, function($total, $item) {
        return $total + ($item['price'] * $item['stock']);
    }, 0);

    echo "<h2>Exercise 9</h2>";
    echo "<ul>";
    echo "<li>Final Price: Rs. " . $totalValue . "</li>";
    echo "</ul>";


    // Exercise 10
    $availableProducts = array_reduce($products, function($count, $item) {
        if ($item['stock'] > 0) {
            return $count + 1;
        }
        return $count;
    }, 0);

    echo "<h2>Exercise 10</h2>";
    echo "<ul>";
    echo "<li>Number of products available in catalogue: " . $availableProducts . "</li>";
    echo "</ul>";


    // Exercise 11
    $reversedProducts = array_reverse($products);

    echo "<h2>Exercise 11</h2>";
    echo "<ul>";

    foreach ($reversedProducts as $item) {
        echo "<li>{$item['name']} - Rs. {$item['price']}</li>";
    }

    echo "</ul>";


    // Load functions.php
    require_once "functions.php";


    // Exercise 12
    echo "<h2>Exercise 12</h2>";
    echo "<ul>";

    foreach ($products as $item) {
        echo "<li>" . $item['name'] . " - " . formatPrice($item['price']) . "</li>";
    }

    echo "</ul>";


    // Exercise 13
    $underPrice = getProductsUnderPrice($products, 1000);

    echo "<h2>Exercise 13</h2>";
    echo "<ul>";

    foreach ($underPrice as $item) {
        echo "<li>" . $item['name'] . " - " . formatPrice($item['price']) . "</li>";
    }

    echo "</ul>";

    ?>

</body>
</html>
