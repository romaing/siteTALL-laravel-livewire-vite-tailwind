<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Stage;

class AdminStages extends Component
{
    public $search = '';
    public $filter = 'all';

    protected $queryString = ['search', 'filter'];

    public function render()
    {
        $query = Stage::with('professeur');

        if ($this->search) {
            $query->where('titre', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
        }

        if ($this->filter !== 'all') {
            $query->where('statut', $this->filter);
        }

        $stages = $query->orderBy('date_debut', 'desc')->paginate(10);

        return view('livewire.admin-stages', [
            'stages' => $stages,
            'stats' => [
                'total' => Stage::count(),
                'a_venir' => Stage::where('statut', 'a_venir')->count(),
                'ouvert' => Stage::where('statut', 'ouvert')->count(),
                'complet' => Stage::where('statut', 'complet')->count(),
                'annule' => Stage::where('statut', 'annule')->count(),
            ]
        ]);
    }
}
