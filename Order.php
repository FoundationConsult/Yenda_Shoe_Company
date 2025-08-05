<?php
// Sample products array (replace with DB fetch if needed)
$products = [
    [
        'id' => 1,
        'name' => 'Product 1',
        'description' => 'Description for product 1.',
        'price' => 19.99,
        'image' => 'Products.png'
    ],
    [
        'id' => 2,
        'name' => 'Product 2',
        'description' => 'Description for product 2.',
        'price' => 29.99,
        'image' => 'Products2.png'
    ]
];

// Handle add to cart
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    foreach ($products as $product) {
        if ($product['id'] == $productId) {
            $_SESSION['cart'][] = $product;
            break;
        }
    }
}

// Handle place order
if (isset($_POST['place_order']) && !empty($_SESSION['cart'])) {
    $orderData = '';
    foreach ($_SESSION['cart'] as $item) {
        $orderData .= "<tr><td>{$item['name']}</td><td>{$item['description']}</td><td>{$item['price']}</td></tr>\n";
    }
    // Append to orders.html table
    $ordersFile = __DIR__ . '/orders.html';
    $ordersContent = file_get_contents($ordersFile);
    $ordersContent = preg_replace('/(<tbody>)(.*?)(<\/tbody>)/is', "$1$orderData$3", $ordersContent);
    file_put_contents($ordersFile, $ordersContent);
    $_SESSION['cart'] = [];
    $orderPlaced = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Products</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/product-cards.css">
</head>
<body>
<div class="container mt-4">
    <h2>Products</h2>
    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-4">
                <div class="card mb-4">
                    <img src="img/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text"><?php echo $product['description']; ?></p>
                        <p class="card-text"><strong>Price: $<?php echo number_format($product['price'], 2); ?></strong></p>
                        <form method="post">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h3>Cart</h3>
    <?php if (!empty($_SESSION['cart'])): ?>
        <table class="table">
            <thead>
                <tr><th>Name</th><th>Description</th><th>Price</th></tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo $item['description']; ?></td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post">
            <button type="submit" name="place_order" class="btn btn-success">Place Order</button>
        </form>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
    <?php if (isset($orderPlaced) && $orderPlaced): ?>
        <div class="alert alert-success mt-3">Order placed successfully!</div>
    <?php endif; ?>
</div>
</body>
</html>
