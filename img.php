<?php
// img.php - Robust image handler for REVIVE Marketplace
// Returns a product image, or a relevant placeholder from LoremFlickr

$img = isset($_GET['img']) ? $_GET['img'] : '';
if (!$img) {
    renderPlaceholder();
    exit;
}

// 0. Handle full URLs directly by streaming them
if (strpos($img, 'http') === 0) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $img);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $data = curl_exec($ch);
    $mime = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    
    if ($data) {
        header("Content-Type: " . ($mime ?? "image/jpeg"));
        echo $data;
        exit;
    }
}

// 1. Try local file first (Sanitize basename to prevent dir traversal)
$filename = basename($img);
$local_path = __DIR__ . '/src/images/products/' . $filename;

if (file_exists($local_path) && is_file($local_path) && $filename !== 'default.jpg') {
    $ext = strtolower(pathinfo($local_path, PATHINFO_EXTENSION));
    $mime = match($ext) {
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
        'svg'  => 'image/svg+xml',
        default => 'image/jpeg',
    };
    header('Content-Type: ' . $mime);
    header('Cache-Control: public, max-age=86400');
    readfile($local_path);
    exit;
}

// 2. If not local or is a keyword/default, fetch from remote or render placeholder
// Keywords like 'headphones', 'earbuds', etc.
$is_standard_file = preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $img);

if (!$is_standard_file || $img === 'default.jpg' || !file_exists($local_path)) {
    // Clean up the product name to make a better search query
    // e.g. "Sony WH-1000XM4 Headphones" -> "Sony Headphones"
    $search_query = $img;
    if ($img === 'default.jpg' || $is_standard_file) {
        $search_query = 'second-hand-item';
    }
    
    // Remove common technical junk like model numbers for better generic matches if specific fails
    $clean_query = preg_replace('/[0-9]{2,}[a-z]*/i', '', $search_query);
    $clean_query = trim(str_replace(['-', '_', '.', '+'], ' ', $clean_query));
    $keyword = urlencode($clean_query);
    
    // Add a unique numeric lock based on the product name to ensure distinct images
    $lock = abs(crc32($img)) % 1000;
    
    // Use LoremFlickr with a much more specific query and a unique lock
    // Removed /all to get more specific results and used the lock for uniqueness
    $remote_url = "https://loremflickr.com/640/640/" . $keyword . "?lock=" . $lock;
    
    // Try CURL first
    $data = false;
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $remote_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (ReviveMarketplace/1.0)');
        $data = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);
        
        if ($data && $info['http_code'] == 200) {
            header('Content-Type: ' . ($info['content_type'] ?? 'image/jpeg'));
            header('Cache-Control: public, max-age=3600');
            echo $data;
            exit;
        }
    }
    
    // Fallback to file_get_contents if CURL fails
    if (!$data && ini_get('allow_url_fopen')) {
        $opts = [
            "http" => [
                "method" => "GET",
                "header" => "User-Agent: Mozilla/5.0 (ReviveMarketplace/1.0)\r\n",
                "timeout" => 8
            ]
        ];
        $context = stream_context_create($opts);
        $data = @file_get_contents($remote_url, false, $context);
    }

    if ($data) {
        // CACHE LOCALLY: If it's a keyword, save it so it becomes a 'real' file
        if (!$is_standard_file) {
            $save_path = __DIR__ . '/src/images/products/' . $filename . '.jpg';
            @file_put_contents($save_path, $data);
        } elseif ($img !== 'default.jpg') {
            @file_put_contents($local_path, $data);
        }

        header('Content-Type: image/jpeg');
        header('Cache-Control: public, max-age=3600');
        echo $data;
        exit;
    }
}

// 3. Last resort placeholder
renderPlaceholder();

function renderPlaceholder() {
    header('Content-Type: image/svg+xml');
    header('Cache-Control: public, max-age=3600');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400">
  <rect width="400" height="400" fill="#f4f6fb"/>
  <rect x="40" y="40" width="320" height="320" rx="24" fill="#ffffff" stroke="#eef0f5" stroke-width="2"/>
  <g transform="translate(140, 120)">
    <rect x="0" y="20" width="120" height="100" rx="10" fill="#00b894" opacity="0.1"/>
    <path d="M10 20 L110 20 L100 0 L20 0 Z" fill="#00b894" opacity="0.2"/>
    <circle cx="60" cy="70" r="25" fill="#00b894" opacity="0.15"/>
    <path d="M50 70 L70 70 M60 60 L60 80" stroke="#00b894" stroke-width="4" stroke-linecap="round" opacity="0.5"/>
  </g>
  <g transform="translate(185, 80) scale(0.6)">
     <path d="M24 4 L30 10 C35 15 38 22 38 29 C38 36 32.2 42 25 42 H23 C15.8 42 10 36 10 29 C10 22 13 15 18 10 L24 4Z" fill="#00b894"/>
     <path d="M24 42 V22" stroke="white" stroke-width="3" stroke-linecap="round"/>
  </g>
  <text x="200" y="280" font-family="'Outfit', sans-serif" font-size="20" font-weight="700" fill="#0f1117" text-anchor="middle">REVIVE</text>
  <text x="200" y="310" font-family="'Outfit', sans-serif" font-size="14" font-weight="500" fill="#8892a4" text-anchor="middle">Product preview</text>
  <text x="200" y="330" font-family="'Outfit', sans-serif" font-size="14" font-weight="500" fill="#8892a4" text-anchor="middle">rendering...</text>
</svg>
<?php
}
?>
