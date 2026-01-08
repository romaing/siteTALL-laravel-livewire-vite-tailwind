<?php

namespace App\Console\Commands;

use App\Models\Media;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ImportMedia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-media';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import existing images from public/images into the media library';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting media import...');

        $directories = [
            'danses' => 'images',
            'professeurs' => 'professeurs',
            'stages' => 'stages'
        ];

        $imported = 0;

        foreach ($directories as $subDir => $collection) {
            $path = public_path("images/{$subDir}");

            if (!File::exists($path)) {
                $this->warn("Directory {$path} does not exist");
                continue;
            }

            $files = File::allFiles($path);

            foreach ($files as $file) {
                $fileName = $file->getFilename();
                $relativePath = "images/{$subDir}/{$fileName}";

                // Check if already exists
                $existing = Media::where('file_name', $fileName)->first();
                if ($existing) {
                    $this->line("Skipping {$fileName} - already exists");
                    continue;
                }

                $mimeType = File::mimeType($file->getPathname());
                $fileSize = $file->getSize();

                Media::create([
                    'name' => pathinfo($fileName, PATHINFO_FILENAME),
                    'file_name' => $fileName,
                    'mime_type' => $mimeType,
                    'path' => $relativePath,
                    'disk' => 'public',
                    'file_size' => $fileSize,
                    'collection' => $collection,
                    'metadata' => [
                        'original_name' => $fileName,
                        'extension' => $file->getExtension(),
                    ]
                ]);

                $imported++;
                $this->line("Imported: {$fileName}");
            }
        }

        $this->info("Import completed! {$imported} files imported.");
    }
}
