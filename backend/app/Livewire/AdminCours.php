<?php

namespace App\Livewire;

use App\Models\Cours;
use App\Models\Professeur;
use Livewire\Component;

class AdminCours extends Component
{
    public function delete($coursId)
    {
        $cours = Cours::find($coursId);
        if ($cours) {
            $cours->delete();
            session()->flash('message', 'Cours supprimé avec succès.');

            // Rafraîchir le planning hebdomadaire
            $this->dispatch('coursUpdated');
        }
    }

    public function render()
    {
        $cours = Cours::with('professeurs')->paginate(10);

        return view('livewire.admin-cours', [
            'cours' => $cours,
            'professeurs' => Professeur::all(),
        ]);
    }
}
