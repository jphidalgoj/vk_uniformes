<?php

namespace App\Console\Commands;

use App\Services\ImageOptimizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OptimizeImagesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:optimize {--width=1600 : Ancho máximo en px} {--quality=82 : Calidad de compresión}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimiza y comprime las imágenes almacenadas en storage/app/public para acelerar la carga de la web';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $storagePath = storage_path('app/public');
        if (! File::isDirectory($storagePath)) {
            $this->error("El directorio {$storagePath} no existe.");

            return self::FAILURE;
        }

        $maxWidth = (int) $this->option('width');
        $quality = (int) $this->option('quality');

        $this->info("Buscando imágenes en {$storagePath}...");
        $files = File::allFiles($storagePath);

        $imageExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $optimizedCount = 0;
        $totalSavedBytes = 0;

        foreach ($files as $file) {
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, $imageExtensions, true)) {
                continue;
            }

            $originalSize = $file->getSize();
            $path = $file->getRealPath();

            $success = ImageOptimizer::optimize($path, $maxWidth, $quality);
            if ($success) {
                clearstatcache(true, $path);
                $newSize = filesize($path);
                $diff = $originalSize - $newSize;
                if ($diff > 0) {
                    $totalSavedBytes += $diff;
                    $optimizedCount++;
                    $savedKb = round($diff / 1024, 1);
                    $this->line("✓ Optimizada: {$file->getRelativePathname()} (-{$savedKb} KB)");
                }
            }
        }

        $totalSavedMb = round($totalSavedBytes / (1024 * 1024), 2);
        $this->info("¡Listo! Se optimizaron {$optimizedCount} imágenes. Espacio ahorrado: {$totalSavedMb} MB.");

        return self::SUCCESS;
    }
}
