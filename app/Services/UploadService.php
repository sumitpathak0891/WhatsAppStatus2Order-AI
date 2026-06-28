<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Central upload service for all file operations.
 *
 * Files are written directly to public/storage/ so no symbolic link is
 * required. Compatible with shared hosting environments (Hostinger, cPanel)
 * where symlink(), exec(), and shell_exec() are disabled.
 *
 * Auto-migration: when imageUrl() is called for a path that doesn't yet exist
 * in public/storage/, the file is transparently copied from the old location
 * (storage/app/public/) on first access — no batch migration required for read
 * paths, but php artisan images:migrate handles bulk migration.
 */
class UploadService
{
    // All public uploads land under public/storage/
    private const DISK = 'public';

    // -------------------------------------------------------------------------
    // Core disk wrappers
    // -------------------------------------------------------------------------

    /**
     * Store an uploaded file and return its relative path.
     *
     * @param  string       $directory  Subdirectory under public/storage (e.g. "products/1/2")
     * @param  string|null  $filename   Leave null to generate a UUID-based name
     */
    public function store(UploadedFile $file, string $directory, ?string $filename = null): string
    {
        $this->ensureDir($directory);

        if ($filename === null) {
            $ext      = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::uuid() . '.' . $ext;
        }

        return $file->storeAs($directory, $filename, self::DISK);
    }

    /**
     * Write raw content (e.g. a generated thumbnail) and return the path.
     */
    public function put(string $path, string $content): string
    {
        $this->ensureDir(dirname($path));
        Storage::disk(self::DISK)->put($path, $content);
        return $path;
    }

    /**
     * Delete one or more files from the public disk.
     */
    public function delete(string|array $paths): void
    {
        $paths = array_filter((array) $paths);
        if ($paths) {
            Storage::disk(self::DISK)->delete($paths);
        }
    }

    // -------------------------------------------------------------------------
    // High-level image helpers
    // -------------------------------------------------------------------------

    /**
     * Upload a single image and return its relative path.
     */
    public function uploadImage(UploadedFile $file, string $directory): string
    {
        return $this->store($file, $directory);
    }

    /**
     * Upload multiple images and return an array of relative paths.
     */
    public function uploadMultipleImages(array $files, string $directory): array
    {
        return array_map(fn ($f) => $this->store($f, $directory), $files);
    }

    /**
     * Delete an image (null-safe).
     */
    public function deleteImage(?string $path): void
    {
        if ($path) {
            $this->delete($path);
        }
    }

    /**
     * Delete old image (if any) and upload a new one.
     */
    public function replaceImage(UploadedFile $file, string $directory, ?string $oldPath = null): string
    {
        $this->deleteImage($oldPath);
        return $this->store($file, $directory);
    }

    // -------------------------------------------------------------------------
    // URL generation (with auto-migration from old storage location)
    // -------------------------------------------------------------------------

    /**
     * Return the public URL for a stored path.
     *
     * If the file is missing from public/storage/ but exists in the legacy
     * location (storage/app/public/), it is copied over automatically on
     * first access — no separate migration step required for reads.
     */
    public function imageUrl(?string $path): string
    {
        if (!$path) {
            return '';
        }

        $newAbsPath = public_path('storage/' . ltrim($path, '/'));

        if (!file_exists($newAbsPath)) {
            $this->autoMigrate($path, $newAbsPath);
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    // -------------------------------------------------------------------------
    // Directory management
    // -------------------------------------------------------------------------

    /**
     * Ensure the given relative directory exists under public/storage/.
     * Uses mkdir with recursive=true; no exec/symlink/shell_exec required.
     */
    public function ensureDir(string $directory): void
    {
        $absPath = public_path('storage/' . ltrim($directory, '/'));

        if (!is_dir($absPath)) {
            mkdir($absPath, 0755, true);
        }
    }

    /**
     * Ensure the public/storage root itself exists.
     * Call this from boot or migration command before any operations.
     */
    public function ensureRoot(): void
    {
        $root = public_path('storage');
        if (!is_dir($root)) {
            mkdir($root, 0755, true);
        }
    }

    // -------------------------------------------------------------------------
    // Auto-migration (private)
    // -------------------------------------------------------------------------

    /**
     * Copy a file from the legacy storage/app/public/ path to public/storage/.
     * Uses only copy() — no symlink, exec, or shell functions.
     */
    private function autoMigrate(string $relativePath, string $newAbsPath): void
    {
        $oldAbsPath = storage_path('app/public/' . ltrim($relativePath, '/'));

        if (!file_exists($oldAbsPath)) {
            return;
        }

        $dir = dirname($newAbsPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        @copy($oldAbsPath, $newAbsPath);
    }
}
