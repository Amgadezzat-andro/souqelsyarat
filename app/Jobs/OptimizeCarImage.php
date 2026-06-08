<?php

namespace App\Jobs;

use App\Models\CarImage;
use App\Support\ImageOptimizer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class OptimizeCarImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;

    public function __construct(public int $carImageId) {}

    public function handle(ImageOptimizer $optimizer): void
    {
        $image = CarImage::find($this->carImageId);
        if (!$image) return; // already removed

        // Skip if appears optimized already and recently reoptimized
        if (str_contains($image->path, '-opt-') && $image->reoptimized_at) {
            return;
        }

        try {
            $originalPath = $image->path;
            $optimizedPath = $optimizer->optimizeExisting($originalPath, dirname($originalPath));
            if ($optimizedPath !== $originalPath) {
                // Retain original_path for future regeneration (do NOT delete)
                $image->path = $optimizedPath;
                if (!$image->original_path) {
                    $image->original_path = $originalPath; // backfill if legacy
                }
                $image->reoptimized_at = now();
                $image->save();
            } else {
                // Even if unchanged, mark timestamp so we don't loop endlessly
                if (!$image->reoptimized_at) {
                    $image->reoptimized_at = now();
                    $image->save();
                }
            }
        } catch (\Throwable $e) {
            report($e);
            // Re-queue maybe? For now we swallow to avoid infinite loops.
        }
    }
}
