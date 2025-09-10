<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 21:40:52
 * Description: UploadFileTrait.php
 */

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait UploadFileTrait
{
    /**
     * @param UploadedFile|null $file
     * @param string $path
     *
     * @return string|null
     */
    public function uploadFile(?UploadedFile $file, string $path): ?string
    {
        if ($file) {
            return $file->store($path, 'public');
        }
        return null;
    }

    /**
     * @param string|null $filePath
     *
     * @return void
     */
    public function deleteFile(?string $filePath): void
    {
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    }
}
