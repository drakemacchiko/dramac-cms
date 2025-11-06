<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageOptimizationService
{
    protected $imageManager;
    protected $maxWidth = 1920;
    protected $maxHeight = 1080;
    protected $quality = 85;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Optimize and resize uploaded image
     */
    public function optimizeImage(UploadedFile $file, array $options = []): string
    {
        $maxWidth = $options['max_width'] ?? $this->maxWidth;
        $maxHeight = $options['max_height'] ?? $this->maxHeight;
        $quality = $options['quality'] ?? $this->quality;
        $directory = $options['directory'] ?? 'optimized';

        // Generate filename
        $filename = time() . '_' . $file->getClientOriginalName();
        $extension = strtolower($file->getClientOriginalExtension());
        
        // Convert to WebP if supported
        if (in_array($extension, ['jpg', 'jpeg', 'png']) && extension_loaded('gd')) {
            $filename = pathinfo($filename, PATHINFO_FILENAME) . '.webp';
        }

        $path = $directory . '/' . $filename;

        // Load and optimize image
        $image = $this->imageManager->read($file->getRealPath());
        
        // Resize if necessary
        if ($image->width() > $maxWidth || $image->height() > $maxHeight) {
            $image->scale($maxWidth, $maxHeight);
        }

        // Optimize and save
        $optimizedImage = $image->toWebp($quality);
        Storage::disk('public')->put($path, $optimizedImage);

        return $path;
    }

    /**
     * Generate multiple image sizes (thumbnails)
     */
    public function generateThumbnails(string $imagePath, array $sizes = []): array
    {
        $defaultSizes = [
            'thumbnail' => ['width' => 150, 'height' => 150],
            'medium' => ['width' => 300, 'height' => 300],
            'large' => ['width' => 768, 'height' => 768],
        ];

        $sizes = array_merge($defaultSizes, $sizes);
        $thumbnails = [];

        if (!Storage::disk('public')->exists($imagePath)) {
            return $thumbnails;
        }

        $image = $this->imageManager->read(Storage::disk('public')->path($imagePath));
        $directory = dirname($imagePath);
        $filename = pathinfo($imagePath, PATHINFO_FILENAME);
        $extension = pathinfo($imagePath, PATHINFO_EXTENSION);

        foreach ($sizes as $sizeName => $dimensions) {
            $thumbnailPath = $directory . '/' . $filename . '_' . $sizeName . '.' . $extension;
            
            $thumbnail = clone $image;
            $thumbnail->scale($dimensions['width'], $dimensions['height']);
            
            Storage::disk('public')->put($thumbnailPath, $thumbnail->toWebp($this->quality));
            $thumbnails[$sizeName] = $thumbnailPath;
        }

        return $thumbnails;
    }

    /**
     * Compress existing image
     */
    public function compressImage(string $imagePath, int $quality = null): bool
    {
        $quality = $quality ?? $this->quality;

        if (!Storage::disk('public')->exists($imagePath)) {
            return false;
        }

        $image = $this->imageManager->read(Storage::disk('public')->path($imagePath));
        $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));

        $compressedImage = match($extension) {
            'jpg', 'jpeg' => $image->toJpeg($quality),
            'png' => $image->toPng(),
            'webp' => $image->toWebp($quality),
            default => $image->toWebp($quality)
        };

        Storage::disk('public')->put($imagePath, $compressedImage);
        
        return true;
    }

    /**
     * Get image dimensions
     */
    public function getDimensions(string $imagePath): array
    {
        if (!Storage::disk('public')->exists($imagePath)) {
            return ['width' => 0, 'height' => 0];
        }

        $image = $this->imageManager->read(Storage::disk('public')->path($imagePath));
        
        return [
            'width' => $image->width(),
            'height' => $image->height(),
        ];
    }

    /**
     * Generate responsive image srcset
     */
    public function generateSrcset(string $imagePath, array $breakpoints = []): string
    {
        $defaultBreakpoints = [480, 768, 1024, 1440, 1920];
        $breakpoints = !empty($breakpoints) ? $breakpoints : $defaultBreakpoints;
        
        $srcset = [];
        $directory = dirname($imagePath);
        $filename = pathinfo($imagePath, PATHINFO_FILENAME);
        $extension = pathinfo($imagePath, PATHINFO_EXTENSION);

        if (!Storage::disk('public')->exists($imagePath)) {
            return '';
        }

        $image = $this->imageManager->read(Storage::disk('public')->path($imagePath));
        $originalWidth = $image->width();

        foreach ($breakpoints as $width) {
            if ($width > $originalWidth) {
                continue;
            }

            $responsivePath = $directory . '/' . $filename . '_' . $width . 'w.' . $extension;
            
            if (!Storage::disk('public')->exists($responsivePath)) {
                $resizedImage = clone $image;
                $resizedImage->scale($width);
                Storage::disk('public')->put($responsivePath, $resizedImage->toWebp($this->quality));
            }

            $srcset[] = asset('storage/' . $responsivePath) . ' ' . $width . 'w';
        }

        return implode(', ', $srcset);
    }

    /**
     * Clean up old image files
     */
    public function cleanupOldImages(int $days = 30): int
    {
        $cutoffDate = now()->subDays($days);
        $deleted = 0;

        $files = Storage::disk('public')->allFiles('optimized');
        
        foreach ($files as $file) {
            $lastModified = Storage::disk('public')->lastModified($file);
            
            if ($lastModified && $lastModified < $cutoffDate->timestamp) {
                Storage::disk('public')->delete($file);
                $deleted++;
            }
        }

        return $deleted;
    }
}