<?php

namespace App\Livewire;

use App\Models\Cours;
use Livewire\Component;

class SemaineType extends Component
{
    public $refreshKey = 0;

    protected $listeners = ['coursUpdated' => 'refreshPlanning'];

    public function refreshPlanning()
    {
        $this->refreshKey++;
        $this->dispatch('$refresh'); // Force le re-render du composant
    }

    public function forceRefresh()
    {
        $this->refreshPlanning();
    }

    public function render()
    {
        // Récupérer tous les cours actifs groupés par jour de la semaine
        $coursParJour = Cours::actif()
            ->with('professeurs')
            ->orderBy('heure_debut')
            ->get()
            ->groupBy('jour_semaine');

        // Ordre des jours de la semaine
        $joursSemaine = [
            'lundi' => 'Lundi',
            'mardi' => 'Mardi',
            'mercredi' => 'Mercredi',
            'jeudi' => 'Jeudi',
            'vendredi' => 'Vendredi',
            'samedi' => 'Samedi',
            'dimanche' => 'Dimanche'
        ];

        return view('livewire.semaine-type', [
            'coursParJour' => $coursParJour,
            'joursSemaine' => $joursSemaine,
        ]);
    }
}
