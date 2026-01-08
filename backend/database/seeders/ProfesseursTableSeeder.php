<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfesseursTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $professeurs = [
            [
                'nom' => 'Dubois',
                'prenom' => 'Marie',
                'email' => 'marie.dubois@dansenormandie.fr',
                'telephone' => '02.31.45.67.89',
                'biographie' => 'Marie est une danseuse passionnée avec plus de 15 ans d\'expérience dans la danse de salon. Spécialisée dans les danses latines, elle enseigne avec passion et rigueur. Diplômée de l\'école supérieure de danse de Paris, elle a participé à de nombreux concours internationaux.',
                'media_id' => 8, // professeur-1.jpg
                'specialites' => ['salsa', 'chachacha', 'rumba'],
                'actif' => true,
            ],
            [
                'nom' => 'Martin',
                'prenom' => 'Pierre',
                'email' => 'pierre.martin@dansenormandie.fr',
                'telephone' => '02.33.45.67.90',
                'biographie' => 'Pierre est un expert en danse standard avec une carrière professionnelle de 20 ans. Champion régional de valse et tango, il transmet sa technique précise et son sens du rythme à tous ses élèves. Il anime également des ateliers de danse pour les entreprises.',
                'media_id' => 9, // professeur-2.jpg
                'specialites' => ['valse', 'tango'],
                'actif' => true,
            ],
            [
                'nom' => 'Leroy',
                'prenom' => 'Sophie',
                'email' => 'sophie.leroy@dansenormandie.fr',
                'telephone' => '02.35.45.67.91',
                'biographie' => 'Sophie est une artiste complète maîtrisant aussi bien les danses modernes que traditionnelles. Avec 12 ans d\'enseignement, elle excelle dans l\'adaptation de son enseignement aux besoins de chaque élève. Elle organise régulièrement des spectacles et des démonstrations.',
                'media_id' => 10, // professeur-3.jpg
                'specialites' => ['rock', 'salsa', 'valse'],
                'actif' => true,
            ],
            [
                'nom' => 'Bernard',
                'prenom' => 'Jean-Claude',
                'email' => 'jc.bernard@dansenormandie.fr',
                'telephone' => '02.31.55.67.92',
                'biographie' => 'Jean-Claude est un pilier de l\'école depuis sa création. Avec plus de 25 ans d\'expérience, il est le maître des danses de compétition. Ses élèves ont remporté de nombreux prix régionaux et nationaux. Il enseigne avec une rigueur et une bienveillance remarquables.',
                'media_id' => null,
                'specialites' => ['tango', 'valse', 'rock'],
                'actif' => true,
            ],
            [
                'nom' => 'Petit',
                'prenom' => 'Isabelle',
                'email' => 'isabelle.petit@dansenormandie.fr',
                'telephone' => '02.33.65.67.93',
                'biographie' => 'Isabelle apporte une touche de créativité et de modernité à l\'enseignement traditionnel. Diplômée en danse contemporaine, elle intègre des éléments modernes aux danses classiques. Ses cours sont appréciés pour leur dynamisme et leur approche innovante.',
                'media_id' => null,
                'specialites' => ['chachacha', 'rumba', 'salsa'],
                'actif' => true,
            ],
        ];

        foreach ($professeurs as $professeur) {
            \App\Models\Professeur::create($professeur);
        }
    }
}
