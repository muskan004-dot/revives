<?php
include 'check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $user_id = $_SESSION['id'];
    $rating = intval($_POST['rating']);
    $comment = $query->validate($_POST['comment']);

    // Insert review
    $review_data = [
        'product_id' => $product_id,
        'user_id' => $user_id,
        'rating' => $rating,
        'comment' => $comment
    ];
    $query->insert('reviews', $review_data);

    // Update average product rating
    $avg_res = $query->executeQuery("SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = $product_id")->fetch_assoc();
    $avg_rating = $avg_res['avg_rating'];
    
    $query->update('products', ['rating' => $avg_rating], "WHERE id = $product_id");

    header("Location: shop-details.php?product_id=$product_id&review=success");
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>
