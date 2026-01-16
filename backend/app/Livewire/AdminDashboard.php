<?php

namespace App\Livewire;

use App\Models\Cours;
use App\Models\Inscription;
use App\Models\Professeur;
use App\Models\Stage;
use App\Models\Message;
use App\Models\Faq;
use Livewire\Component;

class AdminDashboard extends Component
{
    public $totalStages;

    public $totalCours;

    public $totalProfesseurs;

    public $totalInscriptions;

    public $totalMessages;

    public $totalFaq;

    public $totalReadMessages;

    public $recentInscriptions;

    public $upcomingStages;

    public $unreadContacts;

    public function mount()
    {
        $this->totalStages = Stage::count();
        $this->totalCours = \App\Models\Cours::where('actif', true)->count();
        $this->totalProfesseurs = \App\Models\Professeur::where('actif', true)->count();
        $this->totalInscriptions = Inscription::count();
        $this->totalMessages = Message::count();
        $this->totalFaq = Faq::where('active', true)->count();
        $this->totalReadMessages = Message::where('statut', 'lu')->count();

        $this->recentInscriptions = Inscription::with(['stage', 'cours'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $this->upcomingStages = Stage::where('date_debut', '>', now())
            ->orderBy('date_debut')
            ->take(3)
            ->get();

        $this->unreadContacts = Message::where('statut', 'non_lu')
            ->orderBy('created_at', 'desc')
            ->take(5)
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
                'contacts' => $this->totalMessages,
                'faq' => $this->totalFaq,
                'read_contacts' => $this->totalReadMessages,
            ],
            'recentInscriptions' => $this->recentInscriptions,
            'upcomingStages' => $this->upcomingStages,
            'unreadContacts' => $this->unreadContacts,
        ]);
    }
}
