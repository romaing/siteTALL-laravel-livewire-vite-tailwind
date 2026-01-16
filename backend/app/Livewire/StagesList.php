<?php

namespace App\Livewire;

use App\Models\Stage;
use Livewire\Component;

class StagesList extends Component
{
    public function render()
    {
        $stages = Stage::query()
            ->with('media')
            ->where('date_debut', '>', now())
            ->where('statut', '!=', 'annule')
            ->orderBy('date_debut')
            ->take(6)
            ->get();

        return view('livewire.stages-list', ['stages' => $stages]);
    }
}
