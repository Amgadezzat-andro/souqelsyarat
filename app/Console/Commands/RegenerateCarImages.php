<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CarImage;
use App\Support\ImageOptimizer;
use Illuminate\Support\Facades\Storage;

class RegenerateCarImages extends Command
{
    protected $signature = 'images:regenerate {--queue : Dispatch optimization jobs instead of inline} {--ids=* : Specific CarImage IDs only} {--dry-run : Show what would be done without writing}';

    protected $description = 'Reprocess (resize/compress/watermark) car images based on current settings.';

    public function handle(ImageOptimizer $optimizer): int
    {
        $query = CarImage::query();
        if ($this->option('ids')) {
            $query->whereIn('id', $this->option('ids'));
        }
        $total = $query->count();
        if ($total === 0) {
            $this->info('No images found to process.');
            return self::SUCCESS;
        }

        $this->info("Found {$total} image(s). Starting regeneration...");
        $bar = $this->output->createProgressBar($total);

        $queue = $this->option('queue');
        $dry = $this->option('dry-run');

        $processed = 0; $skipped = 0; $failed = 0;

        $query->orderBy('id')->chunk(200, function($chunk) use (&$processed,&$skipped,&$failed,$optimizer,$bar,$queue,$dry) {
            foreach ($chunk as $img) {
                $bar->advance();
                $source = $img->original_path ?: $img->path; // fallback if legacy
                if (!Storage::disk('public')->exists($source)) {
                    $skipped++; continue; }

                if ($dry) { continue; }

                if ($queue) {
                    // Reset reoptimized_at so job runs fresh
                    $img->reoptimized_at = null;
                    $img->save();
                    \App\Jobs\OptimizeCarImage::dispatch($img->id);
                    $processed++; continue;
                }

                try {
                    $optimizedPath = $optimizer->optimizeExisting($source, dirname($source));
                    if ($optimizedPath !== $img->path) {
                        $img->path = $optimizedPath;
                        if (!$img->original_path) $img->original_path = $source;
                        $img->reoptimized_at = now();
                        $img->save();
                        $processed++;
                    } else {
                        $skipped++;
                    }
                } catch (\Throwable $e) {
                    report($e);
                    $failed++; continue;
                }
            }
        });
        $bar->finish();
        $this->newLine(2);
        if ($dry) {
            $this->comment('Dry run complete (no files written).');
        }
        $this->table(['Processed','Skipped','Failed'], [[ $processed, $skipped, $failed ]] );
        return self::SUCCESS;
    }
}
