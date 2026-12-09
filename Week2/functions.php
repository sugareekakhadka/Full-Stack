
<?php

// Exercise 12
function formatPrice($price) {
    return "Rs. " . $price;
}


// Exercise 13
function getProductsUnderPrice($products, $maxPrice) {

    $filteredProducts = array_filter($products, function($item) use ($maxPrice) {
        return $item['price'] <= $maxPrice;
    });

    return $filteredProducts;
}

?>
