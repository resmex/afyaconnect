<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    /**
     * Store a file on the public disk and return its basename (no directory prefix).
     * Uses hashName() to prevent filename collisions and directory traversal.
     */
    public function store(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $filename = $file->hashName();
        Storage::disk($disk)->putFileAs($directory, $file, $filename);
        return $filename;
    }

    /**
     * Delete a file by path. Silently ignores missing files to prevent double-delete errors.
     */
    public function delete(string $path, string $disk = 'public'): void
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    /**
     * Replace an existing file: delete old file, store new file.
     * Returns the new file's basename.
     */
    public function replace(?string $oldPath, UploadedFile $newFile, string $directory, string $disk = 'public'): string
    {
        if ($oldPath) {
            $this->delete($oldPath, $disk);
        }

        return $this->store($newFile, $directory, $disk);
    }

    /**
     * Store a private (non-public) file on the local disk.
     * Returns the full relative path (directory/filename) for DB storage.
     */
    public function storePrivate(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'local');
    }

    /**
     * Delete a private (local disk) file. Silently ignores missing files.
     */
    public function deletePrivate(string $path): void
    {
        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }

    /**
     * Return the public URL for a stored file basename.
     * Example: publicUrl('profile-photos', 'abc123.jpg') → /storage/profile-photos/abc123.jpg
     */
    public function publicUrl(string $directory, string $filename): string
    {
        return Storage::disk('public')->url($directory . '/' . $filename);
    }
}
