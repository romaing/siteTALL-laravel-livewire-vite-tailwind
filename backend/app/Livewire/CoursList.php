<?php

namespace App\Livewire;

use App\Models\Cours;
use Livewire\Component;

class CoursList extends Component
{
    public function render()
    {
        $cours = Cours::with('professeur')->where('actif', true)->get();

        return view('livewire.cours-list', [
            'cours' => $cours,
        ]);
    }
}
