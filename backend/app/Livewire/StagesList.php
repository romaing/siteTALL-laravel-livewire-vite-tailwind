<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Stage;

class StagesList extends Component
{
    public function render()
    {
        $stages = Stage::query()
            ->where('date_debut', '>', now())
            ->where('statut', '!=', 'annule')
            ->orderBy('date_debut')
            ->take(6)
            ->get();

        return view('livewire.stages-list', ['stages' => $stages]);
    }
}
