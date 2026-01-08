<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Je suis débutant, par où commencer ?',
                'answer' => 'Nous recommandons de commencer par le rock français ou la salsa. Ces danses sont accessibles et permettent d\'acquérir rapidement les bases de la danse en couple.',
                'icon' => '🤸‍♀️',
                'order' => 0,
                'active' => true,
            ],
            [
                'question' => 'Dois-je venir avec un partenaire ?',
                'answer' => 'Non ! Vous pouvez venir seul ou en couple. Nous nous efforçons d\'équilibrer les couples pendant les cours. C\'est aussi une excellente occasion de rencontrer de nouvelles personnes.',
                'icon' => '👫',
                'order' => 1,
                'active' => true,
            ],
            [
                'question' => 'Quelle tenue prévoir ?',
                'answer' => 'Prévoyez une tenue confortable qui vous permet de bouger librement. Des chaussures de ville à semelles lisses sont idéales pour débuter.',
                'icon' => '👗',
                'order' => 2,
                'active' => true,
            ],
            [
                'question' => 'À quel moment puis-je commencer un cours ?',
                'answer' => 'Nos cours sont organisés par cycles. Vous pouvez commencer en début de cycle, généralement en septembre, janvier ou avril. Contactez-nous pour connaître les prochaines dates d\'inscription.',
                'icon' => '📅',
                'order' => 3,
                'active' => true,
            ],
            [
                'question' => 'Quelles sont les modalités de paiement ?',
                'answer' => 'Nous acceptons les paiements par chèque, espèces ou virement bancaire. Des facilités de paiement sont possibles sur demande.',
                'icon' => '💰',
                'order' => 4,
                'active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            \App\Models\Faq::create($faq);
        }
    }
}
