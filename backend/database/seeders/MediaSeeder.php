<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\Media;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mediaFiles = Storage::disk('public')->files('media');

        foreach ($mediaFiles as $filePath) {
            // Skip if already exists in database
            $existing = Media::where('path', $filePath)->first();
            if ($existing) {
                continue;
            }

            $fileInfo = pathinfo($filePath);
            $fullPath = Storage::disk('public')->path($filePath);

            if (file_exists($fullPath) && is_file($fullPath)) {
                $mimeType = mime_content_type($fullPath);
                $fileSize = filesize($fullPath);

                // Determine collection based on filename
                $collection = 'professeurs';
                if (strpos($fileInfo['basename'], 'professeur') !== false) {
                    $collection = 'professeurs';
                }

                Media::create([
                    'name' => $fileInfo['filename'],
                    'file_name' => $fileInfo['basename'],
                    'mime_type' => $mimeType,
                    'path' => $filePath,
                    'disk' => 'public',
                    'file_size' => $fileSize,
                    'collection' => $collection,
                ]);
            }
        }
    }
}