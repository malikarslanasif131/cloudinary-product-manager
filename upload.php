<?php
require_once 'includes/functions.php';

$message = null;
$messageType = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate input
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        
        if (empty($name)) {
            throw new Exception("Product name is required");
        }
        
        if ($price <= 0) {
            throw new Exception("Price must be greater than 0");
        }
        
        // Prepare data for product creation
        $productData = [
            'name' => $name,
            'description' => $description,
            'price' => $price
        ];
        
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($_FILES['image']['type'], $allowedImageTypes)) {
                throw new Exception("Invalid image type. Please upload JPEG, PNG, GIF, or WebP files only.");
            }
            
            if ($_FILES['image']['size'] > 10 * 1024 * 1024) { // 10MB limit
                throw new Exception("Image file is too large. Maximum size is 10MB.");
            }
            
            $productData['image'] = $_FILES['image'];
        }
        
        // Handle video upload
        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $allowedVideoTypes = ['video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/webm'];
            if (!in_array($_FILES['video']['type'], $allowedVideoTypes)) {
                throw new Exception("Invalid video type. Please upload MP4, AVI, MOV, WMV, or WebM files only.");
            }
            
            if ($_FILES['video']['size'] > 100 * 1024 * 1024) { // 100MB limit
                throw new Exception("Video file is too large. Maximum size is 100MB.");
            }
            
            $productData['video'] = $_FILES['video'];
        }
        
        $productManager = new ProductManager();
        $productId = $productManager->createProduct($productData);
        
        $message = "Product created successfully!";
        $messageType = "success";
        
        // Redirect to product page after successful creation
        header("Location: product.php?id=" . $productId);
        exit;
        
    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Product - Product Gallery</title>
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
        <h1 class="page-title">Upload New Product</h1>
        
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <form id="productForm" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Product Name *</label>
                    <input type="text" id="name" name="name" class="form-control" required
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4"
                              placeholder="Enter product description..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="price">Price ($) *</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" min="0.01" required
                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="image">Product Image</label>
                    <div class="file-upload">
                        <input type="file" id="image" name="image" accept="image/*">
                        <label for="image" class="file-upload-label">
                            <span>📷 Choose Image File (Max 10MB)</span><br>
                            <small>Supported: JPEG, PNG, GIF, WebP</small>
                        </label>
                    </div>
                    <div class="image-preview"></div>
                </div>
                
                <div class="form-group">
                    <label for="video">Product Video (Optional)</label>
                    <div class="file-upload">
                        <input type="file" id="video" name="video" accept="video/*">
                        <label for="video" class="file-upload-label">
                            <span>🎥 Choose Video File (Max 100MB)</span><br>
                            <small>Supported: MP4, AVI, MOV, WMV, WebM</small>
                        </label>
                    </div>
                    <div class="video-preview"></div>
                </div>
                
                <div class="form-group" style="text-align: center;">
                    <button type="submit" class="btn" id="submitBtn">
                        Upload Product
                    </button>
                    <a href="index.php" class="btn btn-secondary" style="margin-left: 1rem;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
        
        <div style="background: #f8f9fa; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
            <h3>Upload Guidelines</h3>
            <ul style="margin-left: 2rem; line-height: 1.8;">
                <li><strong>Images:</strong> Maximum 10MB, formats: JPEG, PNG, GIF, WebP</li>
                <li><strong>Videos:</strong> Maximum 100MB, formats: MP4, AVI, MOV, WMV, WebM</li>
                <li><strong>Processing:</strong> Files are automatically optimized by Cloudinary</li>
                <li><strong>Storage:</strong> All media is securely stored in the cloud</li>
                <li><strong>Performance:</strong> Images are automatically resized and compressed</li>
            </ul>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 Product Gallery - Powered by Cloudinary</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        // Enhanced file upload handling
        document.getElementById('productForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const imageFile = document.getElementById('image').files[0];
            const videoFile = document.getElementById('video').files[0];
            
            // Show loading state
            submitBtn.innerHTML = '⏳ Uploading...';
            submitBtn.disabled = true;
            
            // If large files, show additional warning
            if (imageFile && imageFile.size > 5 * 1024 * 1024) {
                if (!confirm('Large image detected. Upload may take a while. Continue?')) {
                    submitBtn.innerHTML = 'Upload Product';
                    submitBtn.disabled = false;
                    e.preventDefault();
                    return;
                }
            }
            
            if (videoFile && videoFile.size > 50 * 1024 * 1024) {
                if (!confirm('Large video detected. Upload may take several minutes. Continue?')) {
                    submitBtn.innerHTML = 'Upload Product';
                    submitBtn.disabled = false;
                    e.preventDefault();
                    return;
                }
            }
        });
        
        // Update file upload labels with selected file names
        document.getElementById('image').addEventListener('change', function() {
            const label = this.parentNode.querySelector('.file-upload-label span');
            if (this.files[0]) {
                label.textContent = `📷 ${this.files[0].name}`;
            }
        });
        
        document.getElementById('video').addEventListener('change', function() {
            const label = this.parentNode.querySelector('.file-upload-label span');
            if (this.files[0]) {
                label.textContent = `🎥 ${this.files[0].name}`;
            }
        });
    </script>
</body>
</html>