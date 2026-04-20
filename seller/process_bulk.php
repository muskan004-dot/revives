<?php
include 'check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csvFile'])) {
    $file = $_FILES['csvFile']['tmp_name'];
    $seller_id = $_SESSION['id'];
    
    if (($handle = fopen($file, "r")) !== FALSE) {
        // Skip header row
        fgetcsv($handle, 1000, ",");
        
        $count = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Mapping: name, category_id, price_old, price_current, quantity, description
            $product_data = [
                'name' => $query->validate($data[0]),
                'category_id' => intval($data[1]),
                'seller_id' => $seller_id,
                'price_old' => intval($data[2]),
                'price_current' => intval($data[3]),
                'quantity' => intval($data[4]),
                'description' => $query->validate($data[5]),
                'rating' => 5.0
            ];
            
            $product_id = $query->insert('products', $product_data);
            
            if ($product_id) {
                // Add a default placeholder image for bulk items
                $query->insert('product_images', [
                    'product_id' => $product_id,
                    'image_url' => 'def.jpg' // img.php handles fallback
                ]);
                $count++;
            }
        }
        fclose($handle);
        
        header("Location: index.php?bulk=success&count=$count");
        exit;
    }
}
header("Location: bulk_upload.php?error=failed");
exit;
?>
