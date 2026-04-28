<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Filesystem\Filesystem;

class ImageHelper
{
    /**
     * image upload
     *
     * @param object $file
     * @param string $path
     * @return void
     */

    static function uploadDocument($file, string $path): string
    {
        $path = trim($path, '/');

        $fileName = 'INTRANET-' . time() . '-' . preg_replace('/[^A-Za-z0-9.\-]/', '-', $file->getClientOriginalName());

        $stream = fopen($file->getRealPath(), 'r');

        Storage::disk('public')->writeStream(
            $path . '/' . $fileName,
            $stream
        );

        if (is_resource($stream)) {
            fclose($stream);
        }

        return $fileName;
    }

    /**
     * image delete
     *
     * @param string $image
     * @return void
     */
    static function deleteImage(?string $image)
    {
        $imageExists = file_exists($image);

        if ($imageExists) {
            @unlink($image);
        }
    }
}
