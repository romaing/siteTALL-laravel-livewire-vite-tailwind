<?php

namespace App\Livewire;

use App\Models\Professeur;
use Livewire\Component;

class ProfesseurList extends Component
{
    public function render()
    {
        $professeurs = Professeur::where('actif', true)->orderBy('nom')->get();

        return view('livewire.professeur-list', [
            'professeurs' => $professeurs,
        ]);
    }
}
