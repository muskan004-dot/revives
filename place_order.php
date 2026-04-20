<?php
include 'check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $user_id = $_SESSION['id'];
    
    // Get cart items
    $cartItems = $query->getCartItems($user_id);
    
    if (empty($cartItems)) {
        header("Location: shoping-cart.php?error=empty_cart");
        exit;
    }
    
    // Calculate total price
    $total_price = 0;
    foreach ($cartItems as $item) {
        $total_price += $item['total_price'];
    }
    
    try {
        // Start transaction manually since mysqli class in config.php doesn't expose it directly
        // We'll use the mysqli connection directly from the query object
        $reflection = new ReflectionClass($query);
        $property = $reflection->getProperty('conn');
        $property->setAccessible(true);
        $mysqli = $property->getValue($query);
        
        $mysqli->begin_transaction();
        
        // Insert into orders
        $order_data = [
            'user_id' => $user_id,
            'total_price' => $total_price,
            'status' => 'pending'
        ];
        
        // Use lastInsertId which handles the insert and returns the ID
        $order_id = $query->lastInsertId('orders', $order_data);
        
        if (!$order_id) {
            throw new Exception("Failed to create order.");
        }
        
        foreach ($cartItems as $item) {
            $product_id = $item['id'];
            $qty = $item['number_of_products'];
            $price = $item['price_current'];
            
            // Insert into order_items
            $item_data = [
                'order_id' => $order_id,
                'product_id' => $product_id,
                'quantity' => $qty,
                'price' => $price
            ];
            $query->insert('order_items', $item_data);
            
            // AUTO-UPDATE INVENTORY: Decrement product quantity
            $mysqli->query("UPDATE products SET quantity = quantity - $qty WHERE id = $product_id");
            
            // Check if quantity went negative (optional check)
            $res = $mysqli->query("SELECT quantity FROM products WHERE id = $product_id");
            $product_check = $res->fetch_assoc();
            if ($product_check['quantity'] < 0) {
                throw new Exception("Not enough stock for product: " . $item['name']);
            }
        }
        
        // Clear cart
        $query->delete('cart', "WHERE user_id = $user_id");
        
        $mysqli->commit();
        
        header("Location: order_success.php?order_id=" . $order_id);
        exit;
    } catch (Exception $e) {
        $mysqli->rollback();
        die("Error placing order: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}
?>
