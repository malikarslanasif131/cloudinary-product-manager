<?php
require_once 'includes/functions.php';

try {
    $productManager = new ProductManager();
    $products = $productManager->getAllProducts();
} catch (Exception $e) {
    $error = "Error loading products: " . $e->getMessage();
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Gallery - Cloudinary Demo</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav class="container">
            <div class="logo">Product Gallery</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="upload.php">Upload Product</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1 class="page-title">Our Products</h1>
        
        <?php if (isset($error)): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (empty($products)): ?>
            <div style="text-align: center; margin-top: 3rem;">
                <h2>No products found</h2>
                <p>Start by <a href="upload.php">uploading your first product</a>!</p>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <?php if ($product['image_url']): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="product-image">
                        <?php else: ?>
                            <div class="product-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center; color: #666;">
                                No Image
                            </div>
                        <?php endif; ?>
                        
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description">
                                <?php echo htmlspecialchars(truncateText($product['description'], 80)); ?>
                            </p>
                            <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Product Gallery - Powered by Cloudinary</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>