<?php

namespace App\Services;

class ImageOptimizer
{
    /**
     * Optimiza y redimensiona una imagen en disco manteniendo su relación de aspecto.
     *
     * @param  string  $absolutePath  Ruta absoluta del archivo de imagen
     * @param  int  $maxWidth  Ancho máximo permitido en píxeles (por defecto 1600)
     * @param  int  $quality  Calidad de compresión (1-100, por defecto 82)
     * @return bool Devuelve true si la imagen fue optimizada, false si no se requirió o falló
     */
    public static function optimize(string $absolutePath, int $maxWidth = 1600, int $quality = 82): bool
    {
        if (! file_exists($absolutePath) || ! is_file($absolutePath)) {
            return false;
        }

        $imageInfo = @getimagesize($absolutePath);
        if ($imageInfo === false) {
            return false;
        }

        [$width, $height, $imageType] = $imageInfo;

        if ($width <= 0 || $height <= 0) {
            return false;
        }

        $source = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($absolutePath),
            IMAGETYPE_PNG => @imagecreatefrompng($absolutePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($absolutePath) : false,
            default => false,
        };

        if ($source === false) {
            return false;
        }

        $shouldResize = $width > $maxWidth;
        $targetWidth = $shouldResize ? $maxWidth : $width;
        $targetHeight = $shouldResize ? (int) round(($height * $maxWidth) / $width) : $height;

        $target = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($target === false) {
            imagedestroy($source);

            return false;
        }

        // Manejo de transparencia para PNG y WebP
        if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_WEBP) {
            imagealphablending($target, false);
            imagesavealpha($target, true);
            $transparent = imagecolorallocatealpha($target, 255, 255, 255, 127);
            imagefilledrectangle($target, 0, 0, $targetWidth, $targetHeight, $transparent);
        }

        imagecopyresampled(
            $target,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $width,
            $height
        );

        $saved = match ($imageType) {
            IMAGETYPE_JPEG => imagejpeg($target, $absolutePath, $quality),
            IMAGETYPE_PNG => imagepng($target, $absolutePath, 6),
            IMAGETYPE_WEBP => function_exists('imagewebp') ? imagewebp($target, $absolutePath, $quality) : false,
            default => false,
        };

        imagedestroy($source);
        imagedestroy($target);

        return $saved;
    }
}
