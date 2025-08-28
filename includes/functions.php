<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/cloudinary.php';

class ProductManager {
    private $conn;
    private $cloudinary;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->cloudinary = new CloudinaryManager();
    }
    
    public function getAllProducts() {
        $query = "SELECT * FROM products ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProductById($id) {
        $query = "SELECT * FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function createProduct($data) {
        try {
            $this->conn->beginTransaction();
            
            // Insert basic product data first
            $query = "INSERT INTO products (name, description, price) VALUES (:name, :description, :price)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':price', $data['price']);
            $stmt->execute();
            
            $productId = $this->conn->lastInsertId();
            
            // Handle image upload
            $imageUrl = null;
            $imagePublicId = null;
            if (isset($data['image']) && $data['image']['tmp_name']) {
                $publicId = 'product_' . $productId . '_image';
                $result = $this->cloudinary->uploadImage($data['image']['tmp_name'], $publicId);
                $imageUrl = $result['secure_url'];
                $imagePublicId = $result['public_id'];
            }
            
            // Handle video upload
            $videoUrl = null;
            $videoPublicId = null;
            if (isset($data['video']) && $data['video']['tmp_name']) {
                $publicId = 'product_' . $productId . '_video';
                $result = $this->cloudinary->uploadVideo($data['video']['tmp_name'], $publicId);
                $videoUrl = $result['secure_url'];
                $videoPublicId = $result['public_id'];
            }
            
            // Update product with media URLs
            $updateQuery = "UPDATE products SET image_url = :image_url, video_url = :video_url, 
                           cloudinary_public_id = :image_public_id, cloudinary_video_id = :video_public_id 
                           WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(':image_url', $imageUrl);
            $updateStmt->bindParam(':video_url', $videoUrl);
            $updateStmt->bindParam(':image_public_id', $imagePublicId);
            $updateStmt->bindParam(':video_public_id', $videoPublicId);
            $updateStmt->bindParam(':id', $productId);
            $updateStmt->execute();
            
            $this->conn->commit();
            return $productId;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            throw new Exception("Failed to create product: " . $e->getMessage());
        }
    }
    
    public function deleteProduct($id) {
        try {
            $product = $this->getProductById($id);
            if (!$product) {
                throw new Exception("Product not found");
            }
            
            // Delete from Cloudinary
            if ($product['cloudinary_public_id']) {
                $this->cloudinary->deleteResource($product['cloudinary_public_id'], 'image');
            }
            if ($product['cloudinary_video_id']) {
                $this->cloudinary->deleteResource($product['cloudinary_video_id'], 'video');
            }
            
            // Delete from database
            $query = "DELETE FROM products WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
            
        } catch (Exception $e) {
            throw new Exception("Failed to delete product: " . $e->getMessage());
        }
    }
}

// Utility functions
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function truncateText($text, $length = 100) {
    return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
}

function formatDate($date) {
    return date('M j, Y', strtotime($date));
}
?>