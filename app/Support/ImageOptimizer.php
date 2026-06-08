<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Intervention\Image\ImageManager; // v3
use Intervention\Image\Drivers\Gd\Driver; // can switch to Imagick if available
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class ImageOptimizer
{
    protected ImageManager $manager;

    public function __construct(?ImageManager $manager = null)
    {
        $this->manager = $manager ?? new ImageManager(new Driver());
    }

    /**
     * Optimize an uploaded image and return stored relative path.
     * - Auto orient
     * - Resize down to max width maintaining aspect (default 1600)
     * - Compress (webp preferred if supported / fallback jpeg)
     */
    public function optimizeAndStore(UploadedFile $file, string $directory, ?int $maxWidth = null, ?int $quality = null): string
    {
        $maxWidth = $maxWidth ?? (int) (Setting::get('image_max_width', 1600));
        $quality = $quality ?? (int) (Setting::get('image_quality', 75));
        $image = $this->manager->read($file->getPathname());
        $image->orient();
        if ($image->width() > $maxWidth) {
            $image->scale(width: $maxWidth);
        }

        // Watermark image (preferred) or fallback text
        $wmImagePath = Setting::get('watermark_image_path');
        if ($wmImagePath && Storage::disk('public')->exists($wmImagePath)) {
            try {
                $wmImg = $this->manager->read(Storage::disk('public')->path($wmImagePath));
                // Scale watermark to max 25% width of base image
                $targetWidth = (int) floor($image->width() * 0.25);
                if ($wmImg->width() > $targetWidth) {
                    $wmImg->scale(width: $targetWidth);
                }
                $margin = 20;
                $x = $image->width() - $wmImg->width() - $margin;
                $y = $image->height() - $wmImg->height() - $margin;
                $image->place($wmImg, 'top-left', $x, $y);
            } catch (\Throwable $e) {
                report($e);
            }
        } else {
            $wm = Setting::get('watermark_text');
            if ($wm) {
                $image->text($wm, $image->width() - 20, $image->height() - 20, function($font) {
                    $font->color('rgba(255,255,255,0.85)');
                    $font->align('right');
                    $font->valign('bottom');
                    $font->size(22);
                    $font->angle(0);
                });
            }
        }

        // Decide extension/format
        $supportsWebp = in_array('image/webp', $file->getMimeType() ? [$file->getMimeType()] : []) || function_exists('imagewebp');
        $format = $supportsWebp ? 'webp' : 'jpg';
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safe = str()->slug($filename);
        $finalName = $safe.'-'.uniqid().'.'.$format;
        $path = trim($directory,'/').'/'.$finalName;

        if ($format === 'webp') {
            $encoded = $image->toWebp($quality);
        } else {
            $encoded = $image->toJpeg($quality);
        }

        Storage::disk('public')->put($path, $encoded);
        return $path;
    }

    /**
     * Optimize an already stored file (relative path in public disk) and store optimized version.
     * Returns new optimized path. Does NOT delete source file.
     */
    public function optimizeExisting(string $relativeSourcePath, string $destinationDirectory, ?int $maxWidth = null, ?int $quality = null): string
    {
        if (!Storage::disk('public')->exists($relativeSourcePath)) {
            throw new \RuntimeException('Source file not found for optimization: '.$relativeSourcePath);
        }
        $maxWidth = $maxWidth ?? (int) (Setting::get('image_max_width', 1600));
        $quality = $quality ?? (int) (Setting::get('image_quality', 75));
        $sourcePathAbs = Storage::disk('public')->path($relativeSourcePath);
        $image = $this->manager->read($sourcePathAbs);
        $image->orient();
        if ($image->width() > $maxWidth) {
            $image->scale(width: $maxWidth);
        }

        // Watermark logic reused
        $wmImagePath = Setting::get('watermark_image_path');
        if ($wmImagePath && Storage::disk('public')->exists($wmImagePath)) {
            try {
                $wmImg = $this->manager->read(Storage::disk('public')->path($wmImagePath));
                $targetWidth = (int) floor($image->width() * 0.25);
                if ($wmImg->width() > $targetWidth) {
                    $wmImg->scale(width: $targetWidth);
                }
                $margin = 20;
                $x = $image->width() - $wmImg->width() - $margin;
                $y = $image->height() - $wmImg->height() - $margin;
                $image->place($wmImg, 'top-left', $x, $y);
            } catch (\Throwable $e) {
                report($e);
            }
        } else {
            $wm = Setting::get('watermark_text');
            if ($wm) {
                $image->text($wm, $image->width() - 20, $image->height() - 20, function($font) {
                    $font->color('rgba(255,255,255,0.85)');
                    $font->align('right');
                    $font->valign('bottom');
                    $font->size(22);
                    $font->angle(0);
                });
            }
        }

        $ext = pathinfo($relativeSourcePath, PATHINFO_EXTENSION);
        $base = pathinfo($relativeSourcePath, PATHINFO_FILENAME);
        $safe = str()->slug($base);
        $supportsWebp = function_exists('imagewebp');
        $format = $supportsWebp ? 'webp' : ($ext === 'png' ? 'png' : 'jpg');
        $finalName = $safe.'-opt-'.uniqid().'.'.$format;
        $destPath = trim($destinationDirectory,'/').'/'.$finalName;

        if ($format === 'webp') {
            $encoded = $image->toWebp($quality);
        } elseif ($format === 'png') {
            $encoded = $image->toPng();
        } else {
            $encoded = $image->toJpeg($quality);
        }
        Storage::disk('public')->put($destPath, $encoded);
        return $destPath;
    }
}
