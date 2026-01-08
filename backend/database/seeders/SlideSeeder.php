<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Slide::create([
            'title' => 'Maîtrisez le Rock',
            'description' => 'Découvrez la joie du rock français, danse énergique et conviviale parfaite pour débutants et confirmés. Apprenez les pas avec nos professeurs passionnés.',
            'image_url' => '/images/danses/rock.jpg',
            'badge' => 'Rock Français',
            'button_text' => 'Découvrir le rock',
            'button_link' => '/danses/rock',
            'background_color' => 'linear-gradient(135deg, rgba(255, 107, 107, 0.9), rgba(255, 142, 142, 0.8))',
            'order' => 0,
            'active' => true,
        ]);

        \App\Models\Slide::create([
            'title' => 'Salsa & Tango',
            'description' => 'Plongez dans la passion des danses latines. De la salsa rythmée au tango sensuel, exprimez votre créativité dans une ambiance chaleureuse.',
            'image_url' => '/images/danses/salsa.jpg',
            'badge' => 'Danses Latines',
            'button_text' => 'Explorer les danses',
            'button_link' => '/danses/salsa',
            'background_color' => 'linear-gradient(135deg, rgba(250, 126, 30, 0.9), rgba(253, 160, 133, 0.8))',
            'order' => 1,
            'active' => true,
        ]);

        \App\Models\Slide::create([
            'title' => 'Stage Intensif Printemps',
            'description' => 'Rejoignez-nous pour un week-end exceptionnel de danse ! 3 jours intensifs pour progresser rapidement dans votre style préféré. Places limitées !',
            'image_url' => '/images/stages/stage-1.jpg',
            'badge' => 'Événement Spécial',
            'button_text' => 'S\'inscrire maintenant',
            'button_link' => '/stages',
            'background_color' => 'linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.8))',
            'order' => 2,
            'active' => true,
        ]);
    }
}
