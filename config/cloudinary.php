<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Api\Admin\AdminApi;

// Cloudinary Configuration
Configuration::instance([
    'cloud' => [
        'cloud_name' => 'cloud_name', // Replace with your cloud name
        'api_key' => 'api_key',    // Replace with your API key
        'api_secret' => 'api_secret'  // Replace with your API secret
    ],
    'url' => [
        'secure' => true
    ]
]);

class CloudinaryManager
{
    private $uploadApi;
    private $adminApi;

    public function __construct()
    {
        $this->uploadApi = new UploadApi();
        $this->adminApi = new AdminApi();
    }

    public function uploadImage($filePath, $publicId = null)
    {
        try {
            $options = [
                'folder' => 'products/images',
                'resource_type' => 'image',
                'quality' => 'auto',
                'fetch_format' => 'auto'
            ];

            if ($publicId) {
                $options['public_id'] = $publicId;
            }

            $result = $this->uploadApi->upload($filePath, $options);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Image upload failed: " . $e->getMessage());
        }
    }

    public function uploadVideo($filePath, $publicId = null)
    {
        try {
            $options = [
                'folder' => 'products/videos',
                'resource_type' => 'video',
                'quality' => 'auto'
            ];

            if ($publicId) {
                $options['public_id'] = $publicId;
            }

            $result = $this->uploadApi->upload($filePath, $options);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Video upload failed: " . $e->getMessage());
        }
    }

    public function deleteResource($publicId, $resourceType = 'image')
    {
        try {
            $result = $this->uploadApi->destroy($publicId, ['resource_type' => $resourceType]);
            return $result;
        } catch (Exception $e) {
            throw new Exception("Delete failed: " . $e->getMessage());
        }
    }
}
?>