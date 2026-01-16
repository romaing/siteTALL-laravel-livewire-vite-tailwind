<?php

namespace App\Livewire;

use App\Models\Cours;
use Livewire\Component;
use Carbon\Carbon;

class CalendrierCours extends Component
{
    public function render()
    {
        // Récupérer tous les cours actifs avec leurs professeurs
        $cours = Cours::actif()
            ->with('professeurs')
            ->get();

        // Générer les événements pour le calendrier
        $events = $this->generateCalendarEvents($cours);

        return view('livewire.calendrier-cours', [
            'events' => $events,
        ]);
    }

    private function generateCalendarEvents($cours)
    {
        $events = [];
        $startDate = Carbon::now()->startOfYear(); // Début de l'année
        $endDate = Carbon::now()->endOfYear()->addMonths(6); // Fin juin de l'année suivante

        // Mapping des jours de la semaine en français vers les numéros Carbon
        $jourMapping = [
            'lundi' => Carbon::MONDAY,
            'mardi' => Carbon::TUESDAY,
            'mercredi' => Carbon::WEDNESDAY,
            'jeudi' => Carbon::THURSDAY,
            'vendredi' => Carbon::FRIDAY,
            'samedi' => Carbon::SATURDAY,
            'dimanche' => Carbon::SUNDAY,
        ];

        foreach ($cours as $cour) {
            if (!isset($jourMapping[$cour->jour_semaine])) {
                continue; // Jour non reconnu
            }

            $jourNumero = $jourMapping[$cour->jour_semaine];

            // Générer les dates pour ce cours tout au long de l'année scolaire
            $currentDate = $startDate->copy()->next($jourNumero);

            while ($currentDate->lte($endDate)) {
                // Créer l'événement
                $event = [
                    'id' => 'cours-' . $cour->id . '-' . $currentDate->format('Y-m-d'),
                    'title' => $cour->titre,
                    'start' => $currentDate->format('Y-m-d') . ' ' . $cour->heure_debut->format('H:i:s'),
                    'end' => $currentDate->format('Y-m-d') . ' ' . $cour->heure_fin->format('H:i:s'),
                    'backgroundColor' => $this->getDanceColor($cour->type_danse),
                    'borderColor' => $this->getDanceColor($cour->type_danse, true),
                    'textColor' => '#ffffff',
                    'extendedProps' => [
                        'type_danse' => $cour->type_danse,
                        'niveau' => $cour->niveau,
                        'lieu' => $cour->lieu,
                        'professeurs' => $cour->professeurs->pluck('nom')->implode(', '),
                        'prix_mensuel' => $cour->prix_mensuel,
                    ],
                ];

                $events[] = $event;

                // Passer à la semaine suivante
                $currentDate->addWeek();
            }
        }

        return $events;
    }

    private function getDanceColor($typeDanse, $border = false)
    {
        $colors = [
            'Rock' => ['#667eea', '#5a67d8'],
            'Salsa' => ['#f56565', '#e53e3e'],
            'Tango' => ['#ed8936', '#dd6b20'],
            'Valse' => ['#48bb78', '#38a169'],
            'default' => ['#718096', '#4a5568'],
        ];

        $color = $colors[$typeDanse] ?? $colors['default'];
        return $border ? $color[1] : $color[0];
    }
}
