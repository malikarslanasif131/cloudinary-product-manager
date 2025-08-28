<?php
require_once 'includes/functions.php';

$error = null;
$product = null;

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $error = "Invalid product ID";
} else {
    try {
        $productManager = new ProductManager();
        $product = $productManager->getProductById($_GET['id']);
        
        if (!$product) {
            $error = "Product not found";
        }
    } catch (Exception $e) {
        $error = "Error loading product: " . $e->getMessage();
    }
}

// Handle delete request
if ($_POST['action'] === 'delete' && $product) {
    try {
        $productManager->deleteProduct($product['id']);
        header('Location: index.php?deleted=1');
        exit;
    } catch (Exception $e) {
        $error = "Error deleting product: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? htmlspecialchars($product['name']) : 'Product Not Found'; ?> - Product Gallery</title>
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
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="index.php" class="btn">Back to Home</a>
            </div>
        <?php else: ?>
            <div class="product-details">
                <div class="product-media">
                    <?php if ($product['image_url']): ?>
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php endif; ?>
                    
                    <?php if ($product['video_url']): ?>
                        <video controls width="100%">
                            <source src="<?php echo htmlspecialchars($product['video_url']); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php endif; ?>
                    
                    <?php if (!$product['image_url'] && !$product['video_url']): ?>
                        <div style="background: #f0f0f0; height: 300px; display: flex; align-items: center; justify-content: center; color: #666; border-radius: 10px;">
                            No Media Available
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="product-details-info">
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    <div class="product-details-price"><?php echo formatPrice($product['price']); ?></div>
                    
                    <?php if ($product['description']): ?>
                        <div class="product-details-description">
                            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="product-actions" style="margin-top: 2rem;">
                        <a href="index.php" class="btn btn-secondary">Back to Products</a>
                        <form method="POST" style="display: inline-block; margin-left: 1rem;">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Are you sure you want to delete this product?')">
                                Delete Product
                            </button>
                        </form>
                    </div>
                    
                    <div class="product-meta">
                        <h4>Product Information</h4>
                        <p><strong>Product ID:</strong> #<?php echo $product['id']; ?></p>
                        <p><strong>Added:</strong> <?php echo formatDate($product['created_at']); ?></p>
                        <?php if ($product['updated_at'] !== $product['created_at']): ?>
                            <p><strong>Last Updated:</strong> <?php echo formatDate($product['updated_at']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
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