<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportMissingProfessorPhotos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-missing-professor-photos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import missing professor photos using the MediaLibrary upload logic';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $imageFiles = [
            'professeur-4.jpg' => 'Isabelle Petit',
            'professeur-5.jpg' => 'Jean-Claude Bernard'
        ];

        foreach ($imageFiles as $fileName => $profName) {
            $sourcePath = storage_path('app/public/images/professeurs/' . $fileName);

            if (!file_exists($sourcePath)) {
                $this->error("File not found: {$sourcePath}");
                continue;
            }

            // Create a temporary uploaded file object
            $tempFile = tmpfile();
            $tempPath = stream_get_meta_data($tempFile)['uri'];
            copy($sourcePath, $tempPath);

            $uploadedFile = new \Illuminate\Http\UploadedFile(
                $tempPath,
                $fileName,
                mime_content_type($sourcePath),
                null,
                true
            );

            // Use the same logic as MediaLibrary
            $originalName = $uploadedFile->getClientOriginalName();
            $fileNameStored = time() . '_' . $originalName;
            $path = $uploadedFile->storeAs('media', $fileNameStored, 'public');

            \App\Models\Media::create([
                'name' => $profName,
                'file_name' => $fileNameStored,
                'mime_type' => $uploadedFile->getMimeType(),
                'path' => $path,
                'disk' => 'public',
                'file_size' => $uploadedFile->getSize(),
                'collection' => 'professeurs',
                'metadata' => [
                    'original_name' => $originalName,
                    'extension' => $uploadedFile->getClientOriginalExtension(),
                ]
            ]);

            fclose($tempFile);
            $this->info("Imported: {$profName} -> {$fileNameStored}");
        }

        $this->info('Import completed!');
    }
}
