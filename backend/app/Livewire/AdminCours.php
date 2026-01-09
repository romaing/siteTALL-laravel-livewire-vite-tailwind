<?php

namespace App\Livewire;

use App\Models\Cours;
use App\Models\Professeur;
use Livewire\Component;

class AdminCours extends Component
{
    public $showForm = false;

    public $editingCours = null;

    public $form = [
        'titre' => '',
        'description' => '',
        'type_danse' => '',
        'niveau' => '',
        'jour_semaine' => '',
        'heure_debut' => '',
        'heure_fin' => '',
        'lieu' => '',
        'adresse' => '',
        'ville' => '',
        'code_postal' => '',
        'prix_mensuel' => '',
        'prix_essai' => '',
        'actif' => true,
    ];

    public $selectedProfesseurs = [];

    protected $rules = [
        'form.titre' => 'required|string|max:255',
        'form.description' => 'nullable|string',
        'form.type_danse' => 'required|string|max:255',
        'form.niveau' => 'required|string|max:255',
        'form.jour_semaine' => 'required|string|max:255',
        'form.heure_debut' => 'required',
        'form.heure_fin' => 'required',
        'form.lieu' => 'nullable|string|max:255',
        'form.adresse' => 'nullable|string|max:255',
        'form.ville' => 'nullable|string|max:255',
        'form.code_postal' => 'nullable|string|max:10',
        'form.prix_mensuel' => 'required|numeric|min:0',
        'form.prix_essai' => 'nullable|numeric|min:0',
        'form.actif' => 'boolean',
        'selectedProfesseurs' => 'array',
        'selectedProfesseurs.*' => 'exists:professeurs,id',
    ];

    public function toggleForm()
    {
        $this->showForm = ! $this->showForm;
        if (! $this->showForm) {
            $this->editingCours = null;
            $this->resetForm();
        }
    }

    public function edit($coursId)
    {
        $cours = Cours::with('professeurs')->find($coursId);
        if ($cours) {
            $this->editingCours = $cours;
            $this->form = $cours->toArray();

            // Formater les heures pour les inputs time (HH:MM)
            if ($cours->heure_debut) {
                $this->form['heure_debut'] = $cours->heure_debut->format('H:i');
            }
            if ($cours->heure_fin) {
                $this->form['heure_fin'] = $cours->heure_fin->format('H:i');
            }

            $this->selectedProfesseurs = $cours->professeurs->pluck('id')->toArray();
            $this->showForm = true;
        }
    }

    public function create()
    {
        $this->validate();

        $cours = Cours::create($this->form);
        $cours->professeurs()->attach($this->selectedProfesseurs);

        session()->flash('message', 'Cours créé avec succès.');
        $this->toggleForm();
    }

    public function update()
    {
        $this->validate();

        if ($this->editingCours) {
            $this->editingCours->update($this->form);
            $this->editingCours->professeurs()->sync($this->selectedProfesseurs);

            session()->flash('message', 'Cours modifié avec succès.');
            $this->toggleForm();
        }
    }

    public function delete($coursId)
    {
        $cours = Cours::find($coursId);
        if ($cours) {
            $cours->delete();
            session()->flash('message', 'Cours supprimé avec succès.');
        }
    }

    private function resetForm()
    {
        $this->form = [
            'titre' => '',
            'description' => '',
            'type_danse' => '',
            'niveau' => '',
            'jour_semaine' => '',
            'heure_debut' => '',
            'heure_fin' => '',
            'lieu' => '',
            'adresse' => '',
            'ville' => '',
            'code_postal' => '',
            'prix_mensuel' => '',
            'prix_essai' => '',
            'actif' => true,
        ];
        $this->selectedProfesseurs = [];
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
