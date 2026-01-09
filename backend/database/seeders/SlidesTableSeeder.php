<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SlidesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Maîtrisez le Rock Français',
                'description' => 'Découvrez la joie du rock français, danse énergique et conviviale parfaite pour débutants et confirmés. Laissez-vous emporter par le rythme endiablé !',
                'image_url' => '/images/danses/rock.jpg',
                'badge' => 'Rock Français',
                'button_text' => 'Voir nos cours',
                'button_link' => '/cours',
                'background_color' => 'linear-gradient(135deg, rgba(255, 107, 107, 0.9), rgba(255, 142, 142, 0.8))',
                'order' => 1,
                'active' => true,
            ],
            [
                'title' => 'Dansez la Salsa',
                'description' => 'Plongez dans l\'univers passionné de la salsa portoricaine. Mouvements sensuels et rythmes latins vous attendent pour une expérience inoubliable.',
                'image_url' => '/images/danses/salsa.jpg',
                'badge' => 'Salsa Portoricaine',
                'button_text' => 'Nos professeurs',
                'button_link' => '/professeurs',
                'background_color' => 'linear-gradient(135deg, rgba(250, 126, 30, 0.8), rgba(253, 160, 133, 0.7))',
                'order' => 2,
                'active' => true,
            ],
            [
                'title' => 'L\'Âme du Tango',
                'description' => 'Explorez la passion du tango argentin, danse élégante et intense. Maîtrisez les pas complexes et laissez-vous guider par la musique.',
                'image_url' => '/images/danses/tango.jpg',
                'badge' => 'Tango Argentin',
                'button_text' => 'Voir les tarifs',
                'button_link' => '/tarifs',
                'background_color' => 'linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.7))',
                'order' => 3,
                'active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            \App\Models\Slide::create($slide);
        }
    }
}
