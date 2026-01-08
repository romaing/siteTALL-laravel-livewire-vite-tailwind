<?php

namespace App\Livewire;

use Livewire\Component;

class ProfesseurList extends Component
{
    public function render()
    {
        // Pour le moment, retournons des données statiques
        // La vue professeurs.blade.php utilise déjà un design complet
        return view('livewire.professeur-list');
    }
}
