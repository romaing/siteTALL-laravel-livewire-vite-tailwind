<?php

namespace App\Livewire;

use App\Models\Professeur;
use Livewire\Component;

class AdminProfesseurs extends Component
{
    public function delete($professeurId)
    {
        $professeur = Professeur::find($professeurId);
        if ($professeur) {
            $professeur->delete();
            session()->flash('message', 'Professeur supprimé avec succès.');
        }
    }

    public function render()
    {
        $professeurs = Professeur::with('media')->paginate(10);

        return view('livewire.admin-professeurs', [
            'professeurs' => $professeurs,
        ]);
    }
}
