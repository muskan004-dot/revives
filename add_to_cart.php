<?php 
include 'check.php';

// Support both POST (AJAX) and GET (Legacy/Manual)
$productId = isset($_POST['product_id']) ? $_POST['product_id'] : (isset($_GET['product_id']) ? $_GET['product_id'] : null);
$quantity = isset($_POST['quantity']) ? $_POST['quantity'] : (isset($_GET['quantity']) ? $_GET['quantity'] : 1);

if ($productId && isset($_SESSION['id'])) {
    $userId = $_SESSION['id'];

    // Check if item already exists in cart for this user
    $existing = $query->select('cart', "id, number_of_products", "WHERE product_id = $productId AND user_id = $userId ");
    
    if (isset($existing[0]['id'])) {
        // Increment quantity
        $newQty = $existing[0]['number_of_products'] + $quantity;
        $id = $existing[0]['id'];
        $query->rawQuery("UPDATE cart SET number_of_products = $newQty WHERE id = $id");
        echo "updated";
    } else {
        // New insert
        $cartData = array(
            'user_id' => $userId,
            'product_id' => $productId,
            'number_of_products' => $quantity
        );
        $query->insert('cart', $cartData);
        echo "inserted";
    }
} else {
    echo "error";
}
?>
