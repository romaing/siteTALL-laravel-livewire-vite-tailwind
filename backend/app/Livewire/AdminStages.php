<?php

namespace App\Livewire;

use App\Models\Professeur;
use App\Models\Stage;
use Livewire\Component;

class AdminStages extends Component
{
    public $search = '';

    public $filter = 'all';

    public $showCreateModal = false;

    public $showEditModal = false;

    public $editingStage = null;

    public $form = [
        'titre' => '',
        'description' => '',
        'programme' => '',
        'date_debut' => '',
        'date_fin' => '',
        'lieu' => '',
        'adresse' => '',
        'ville' => '',
        'code_postal' => '',
        'capacite' => '',
        'prix' => '',
        'niveau' => '',
        'types_danse' => [],
        'photo_url' => '',
        'statut' => 'a_venir',
        'hebergement_disponible' => false,
        'infos_hebergement' => '',
        'repas_inclus' => false,
        'infos_repas' => '',
        'professeur_id' => '',
    ];

    protected $queryString = ['search', 'filter'];

    protected $rules = [
        'form.titre' => 'required|string|max:255',
        'form.description' => 'required|string',
        'form.programme' => 'nullable|string',
        'form.date_debut' => 'required|date',
        'form.date_fin' => 'required|date|after_or_equal:form.date_debut',
        'form.lieu' => 'required|string|max:255',
        'form.adresse' => 'nullable|string|max:255',
        'form.ville' => 'nullable|string|max:255',
        'form.code_postal' => 'nullable|string|max:10',
        'form.capacite' => 'required|integer|min:1',
        'form.prix' => 'required|numeric|min:0',
        'form.niveau' => 'required|string|max:255',
        'form.types_danse' => 'nullable|array',
        'form.photo_url' => 'nullable|url',
        'form.statut' => 'required|in:a_venir,ouvert,complet,annule',
        'form.hebergement_disponible' => 'boolean',
        'form.infos_hebergement' => 'nullable|string',
        'form.repas_inclus' => 'boolean',
        'form.infos_repas' => 'nullable|string',
        'form.professeur_id' => 'nullable|exists:professeurs,id',
    ];

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal($stageId)
    {
        $stage = Stage::find($stageId);
        if ($stage) {
            $this->editingStage = $stage;
            $this->form = $stage->toArray();
            $this->form['types_danse'] = $stage->types_danse ?? [];
            $this->showEditModal = true;
        }
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->editingStage = null;
        $this->resetForm();
    }

    public function create()
    {
        $this->validate();

        // Calculer places disponibles
        $this->form['places_disponibles'] = $this->form['capacite'];

        Stage::create($this->form);

        session()->flash('message', 'Stage créé avec succès.');
        $this->closeModals();
    }

    public function update()
    {
        $this->validate();

        if ($this->editingStage) {
            // Recalculer places disponibles si capacité changée
            if ($this->editingStage->capacite != $this->form['capacite']) {
                $inscriptions = $this->editingStage->inscriptions()->count();
                $this->form['places_disponibles'] = max(0, $this->form['capacite'] - $inscriptions);
            }

            $this->editingStage->update($this->form);

            session()->flash('message', 'Stage modifié avec succès.');
            $this->closeModals();
        }
    }

    public function delete($stageId)
    {
        $stage = Stage::find($stageId);
        if ($stage) {
            $stage->delete();
            session()->flash('message', 'Stage supprimé avec succès.');
        }
    }

    private function resetForm()
    {
        $this->form = [
            'titre' => '',
            'description' => '',
            'programme' => '',
            'date_debut' => '',
            'date_fin' => '',
            'lieu' => '',
            'adresse' => '',
            'ville' => '',
            'code_postal' => '',
            'capacite' => '',
            'prix' => '',
            'niveau' => '',
            'types_danse' => [],
            'photo_url' => '',
            'statut' => 'a_venir',
            'hebergement_disponible' => false,
            'infos_hebergement' => '',
            'repas_inclus' => false,
            'infos_repas' => '',
            'professeur_id' => '',
        ];
    }

    public function render()
    {
        $query = Stage::with('professeur');

        if ($this->search) {
            $query->where('titre', 'like', '%'.$this->search.'%')
                ->orWhere('description', 'like', '%'.$this->search.'%');
        }

        if ($this->filter !== 'all') {
            $query->where('statut', $this->filter);
        }

        $stages = $query->orderBy('date_debut', 'desc')->paginate(10);

        return view('livewire.admin-stages', [
            'stages' => $stages,
            'professeurs' => Professeur::all(),
            'stats' => [
                'total' => Stage::count(),
                'a_venir' => Stage::where('statut', 'a_venir')->count(),
                'ouvert' => Stage::where('statut', 'ouvert')->count(),
                'complet' => Stage::where('statut', 'complet')->count(),
                'annule' => Stage::where('statut', 'annule')->count(),
            ],
        ]);
    }
}
