<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarifsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tarifs = [
            [
                'nom' => 'Cours collectif adulte',
                'description' => 'Cours collectif de danse pour adultes débutants, 1h30 par semaine',
                'prix' => 45.00,
                'duree_mois' => 10,
                'type_danse' => 'salsa',
                'niveau' => 'débutant',
                'actif' => true,
                'places_disponibles' => 15,
                'date_debut' => '2026-09-01',
                'date_fin' => '2027-06-30',
            ],
            [
                'nom' => 'Cours collectif adulte',
                'description' => 'Cours collectif de danse pour adultes de niveau intermédiaire, 1h30 par semaine',
                'prix' => 50.00,
                'duree_mois' => 10,
                'type_danse' => 'salsa',
                'niveau' => 'intermédiaire',
                'actif' => true,
                'places_disponibles' => 12,
                'date_debut' => '2026-09-01',
                'date_fin' => '2027-06-30',
            ],
            [
                'nom' => 'Cours particulier adulte',
                'description' => 'Cours particulier de danse pour adulte, 1 heure individuelle',
                'prix' => 60.00,
                'duree_mois' => 12,
                'actif' => true,
                'places_disponibles' => null,
                'date_debut' => '2026-01-01',
                'date_fin' => '2026-12-31',
            ],
            [
                'nom' => 'Stage intensif été - Tous niveaux',
                'description' => 'Stage intensif d\'une semaine en été, 4h par jour, repas inclus',
                'prix' => 350.00,
                'duree_mois' => 1,
                'actif' => true,
                'places_disponibles' => 20,
                'date_debut' => '2026-07-15',
                'date_fin' => '2026-07-21',
            ],
            [
                'nom' => 'Abonnement annuel adulte',
                'description' => 'Abonnement annuel avec 2 cours par semaine, réduction de 10%',
                'prix' => 480.00,
                'duree_mois' => 12,
                'actif' => true,
                'places_disponibles' => null,
                'date_debut' => '2026-09-01',
                'date_fin' => '2027-08-31',
            ],
            [
                'nom' => 'Cours enfant (6-12 ans)',
                'description' => 'Cours de danse pour enfants, 1h par semaine avec approche ludique',
                'prix' => 35.00,
                'duree_mois' => 10,
                'niveau' => 'débutant',
                'actif' => true,
                'places_disponibles' => 10,
                'date_debut' => '2026-09-01',
                'date_fin' => '2027-06-30',
            ],
        ];

        foreach ($tarifs as $tarif) {
            \App\Models\Tarif::create($tarif);
        }
    }
}
