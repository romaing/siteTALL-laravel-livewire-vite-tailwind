<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Stage;
use App\Models\Cours;
use App\Models\Professeur;
use App\Models\Inscription;

class AdminDashboard extends Component
{
    public $totalStages;
    public $totalCours;
    public $totalProfesseurs;
    public $totalInscriptions;
    public $recentInscriptions;
    public $upcomingStages;

    public function mount()
    {
        $this->totalStages = Stage::count();
        $this->totalCours = Cours::count();
        $this->totalProfesseurs = Professeur::count();
        $this->totalInscriptions = Inscription::count();
        
        $this->recentInscriptions = Inscription::with(['stage', 'cours'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $this->upcomingStages = Stage::where('date_debut', '>', now())
            ->orderBy('date_debut')
            ->take(3)
            ->get();
    }

    public function render()
    {
        return view('livewire.admin-dashboard', [
            'stats' => [
                'stages' => $this->totalStages,
                'cours' => $this->totalCours,
                'professeurs' => $this->totalProfesseurs,
                'inscriptions' => $this->totalInscriptions,
            ],
            'recentInscriptions' => $this->recentInscriptions,
            'upcomingStages' => $this->upcomingStages,
        ]);
    }
}
