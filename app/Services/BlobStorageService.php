<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use VercelBlobPhp\Client;
use VercelBlobPhp\CommonCreateBlobOptions;

class BlobStorageService
{
    /**
     * Upload a file to Vercel Blob when BLOB_READ_WRITE_TOKEN is configured,
     * falling back to local storage during local development.
     */
    public function upload(UploadedFile $file, string $folder = 'uploads', string $localMode = 'public_uploads'): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin';
        $filename = time() . '_' . Str::random(8) . '.' . $extension;
        $folder = trim($folder, '/');

        $token = $this->getToken();
        if ($token !== '') {
            $client = new Client($token);
            $contents = file_get_contents($file->getRealPath());
            $pathname = ($folder !== '' ? $folder . '/' : '') . $filename;

            $result = $client->put(
                path: $pathname,
                content: $contents,
                options: new CommonCreateBlobOptions(
                    access: 'public',
                    addRandomSuffix: false,
                    contentType: $file->getMimeType() ?: null,
                    allowOverwrite: true,
                )
            );

            return $result->url;
        }

        if ($localMode === 'storage_public') {
            return $file->store($folder ?: 'uploads', 'public');
        }

        $targetDir = public_path($folder ?: 'uploads');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $file->move($targetDir, $filename);

        return ($folder ?: 'uploads') . '/' . $filename;
    }

    /**
     * Delete a stored file from Vercel Blob or local storage.
     */
    public function delete(?string $path): void
    {
        if (!$path) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $token = $this->getToken();
            if ($token !== '') {
                $client = new Client($token);
                $client->del([$path]);
            }
            return;
        }

        $relative = ltrim($path, '/');
        if (str_starts_with($relative, 'uploads/')) {
            $fullPath = public_path($relative);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
            return;
        }

        Storage::disk('public')->delete($relative);
    }

    /**
     * Resolve a stored media path or Vercel Blob URL into a renderable URL.
     */
    public static function mediaUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $relative = ltrim($path, '/');
        if (str_starts_with($relative, 'uploads/')) {
            return asset($relative);
        }

        return asset('storage/' . $relative);
    }

    private function getToken(): string
    {
        return (string) (
            $_ENV['BLOB_READ_WRITE_TOKEN']
            ?? $_SERVER['BLOB_READ_WRITE_TOKEN']
            ?? getenv('BLOB_READ_WRITE_TOKEN')
            ?: ''
        );
    }
}

