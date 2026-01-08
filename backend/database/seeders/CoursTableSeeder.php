<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoursTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cours = [
            [
                'titre' => 'Initiation Rock',
                'description' => 'Cours d\'initiation au rock acrobatique pour débutants. Apprenez les bases du rythme et des figures simples.',
                'type_danse' => 'rock',
                'niveau' => 'débutant',
                'jour_semaine' => 'lundi',
                'heure_debut' => '19:00',
                'heure_fin' => '20:30',
                'lieu' => 'Salle des fêtes de Caen',
                'adresse' => 'Place de la République',
                'ville' => 'Caen',
                'code_postal' => '14000',
                'prix_mensuel' => 45.00,
                'prix_essai' => 15.00,
                'actif' => true,
            ],
            [
                'titre' => 'Salsa Portoricaine Avancé',
                'description' => 'Cours de salsa portoricaine pour danseurs confirmés. Travail sur les figures complexes et l\'improvisation.',
                'type_danse' => 'salsa',
                'niveau' => 'avancé',
                'jour_semaine' => 'mercredi',
                'heure_debut' => '20:00',
                'heure_fin' => '21:30',
                'lieu' => 'Salle de danse Le Rythme',
                'adresse' => 'Rue des Arts',
                'ville' => 'Rouen',
                'code_postal' => '76000',
                'prix_mensuel' => 55.00,
                'prix_essai' => 20.00,
                'actif' => true,
            ],
            [
                'titre' => 'Valse Viennoise Intermédiaire',
                'description' => 'Perfectionnez votre valse viennoise avec des figures plus complexes et un travail sur la musicalité.',
                'type_danse' => 'valse',
                'niveau' => 'intermédiaire',
                'jour_semaine' => 'jeudi',
                'heure_debut' => '19:30',
                'heure_fin' => '21:00',
                'lieu' => 'Palais des Congrès',
                'adresse' => 'Esplanade de la Paix',
                'ville' => 'Le Havre',
                'code_postal' => '76600',
                'prix_mensuel' => 50.00,
                'prix_essai' => 18.00,
                'actif' => true,
            ],
            [
                'titre' => 'Cha-cha-cha Débutant',
                'description' => 'Découvrez le cha-cha-cha cubain dans une ambiance conviviale. Pas de partenaire requis.',
                'type_danse' => 'chachacha',
                'niveau' => 'débutant',
                'jour_semaine' => 'mardi',
                'heure_debut' => '18:30',
                'heure_fin' => '20:00',
                'lieu' => 'Centre Culturel',
                'adresse' => 'Boulevard des Belges',
                'ville' => 'Cherbourg',
                'code_postal' => '50100',
                'prix_mensuel' => 42.00,
                'prix_essai' => 12.00,
                'actif' => true,
            ],
            [
                'titre' => 'Tango Argentin',
                'description' => 'Explorez les subtilités du tango argentin avec ses figures emblématiques et son expressivité.',
                'type_danse' => 'tango',
                'niveau' => 'intermédiaire',
                'jour_semaine' => 'vendredi',
                'heure_debut' => '20:30',
                'heure_fin' => '22:00',
                'lieu' => 'Studio de Danse',
                'adresse' => 'Rue de la Liberté',
                'ville' => 'Évreux',
                'code_postal' => '27000',
                'prix_mensuel' => 52.00,
                'prix_essai' => 18.00,
                'actif' => true,
            ],
            [
                'titre' => 'Rumba Cubaine',
                'description' => 'Découvrez la sensualité de la rumba cubaine avec ses mouvements fluides et expressifs.',
                'type_danse' => 'rumba',
                'niveau' => 'débutant',
                'jour_semaine' => 'samedi',
                'heure_debut' => '14:00',
                'heure_fin' => '15:30',
                'lieu' => 'Salle Municipale',
                'adresse' => 'Place de la Mairie',
                'ville' => 'Alençon',
                'code_postal' => '61000',
                'prix_mensuel' => 48.00,
                'prix_essai' => 15.00,
                'actif' => true,
            ],
        ];

        foreach ($cours as $data) {
            $coursModel = \App\Models\Cours::create($data);

            // Assigner des professeurs selon les spécialités
            $professeurs = \App\Models\Professeur::whereJsonContains('specialites', $data['type_danse'])->get();
            $coursModel->professeurs()->attach($professeurs->pluck('id'));
        }
    }
}
