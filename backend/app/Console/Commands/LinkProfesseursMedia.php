<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class LinkProfesseursMedia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:link-professeurs-media';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Link existing professors to their corresponding media files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $professeurs = \App\Models\Professeur::all();
        $linked = 0;

        foreach ($professeurs as $professeur) {
            // Trouver le média correspondant basé sur le nom du fichier dans l'ancien photo_url
            $fileName = basename($professeur->photo_url ?? '');
            if ($fileName) {
                $media = \App\Models\Media::where('file_name', $fileName)->first();
                if ($media) {
                    $professeur->update(['media_id' => $media->id]);
                    $linked++;
                    $this->line("Linked {$professeur->prenom} {$professeur->nom} to media {$media->file_name}");
                }
            }
        }

        $this->info("Linked {$linked} professors to their media.");
    }
}
