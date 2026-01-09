<?php

namespace App\Livewire;

use App\Models\Tarif;
use Livewire\Component;

class AdminTarifs extends Component
{
    public $showForm = false;
    public $editingTarif = null;

    public $form = [
        'nom' => '',
        'description' => '',
        'prix' => '',
        'duree_mois' => 1,
        'type_danse' => '',
        'niveau' => '',
        'actif' => true,
        'places_disponibles' => '',
        'date_debut' => '',
        'date_fin' => '',
    ];

    protected $rules = [
        'form.nom' => 'required|string|max:255',
        'form.description' => 'nullable|string',
        'form.prix' => 'required|numeric|min:0',
        'form.duree_mois' => 'required|integer|min:1',
        'form.type_danse' => 'nullable|string|max:255',
        'form.niveau' => 'nullable|string|max:255',
        'form.actif' => 'boolean',
        'form.places_disponibles' => 'nullable|integer|min:0',
        'form.date_debut' => 'nullable|date',
        'form.date_fin' => 'nullable|date|after_or_equal:form.date_debut',
    ];

    public function toggleForm()
    {
        $this->showForm = ! $this->showForm;
        if (! $this->showForm) {
            $this->editingTarif = null;
            $this->resetForm();
        }
    }

    public function edit($tarifId)
    {
        $tarif = Tarif::find($tarifId);
        if ($tarif) {
            $this->editingTarif = $tarif;
            $this->form = $tarif->toArray();
            $this->showForm = true;
        }
    }

    public function create()
    {
        $this->validate();

        Tarif::create($this->form);

        session()->flash('message', 'Tarif créé avec succès.');
        $this->toggleForm();
    }

    public function update()
    {
        $this->validate();

        if ($this->editingTarif) {
            $this->editingTarif->update($this->form);

            session()->flash('message', 'Tarif modifié avec succès.');
            $this->toggleForm();
        }
    }

    public function delete($tarifId)
    {
        $tarif = Tarif::find($tarifId);
        if ($tarif) {
            $tarif->delete();
            session()->flash('message', 'Tarif supprimé avec succès.');
        }
    }

    private function resetForm()
    {
        $this->form = [
            'nom' => '',
            'description' => '',
            'prix' => '',
            'duree_mois' => 1,
            'type_danse' => '',
            'niveau' => '',
            'actif' => true,
            'places_disponibles' => '',
            'date_debut' => '',
            'date_fin' => '',
        ];
    }

    public function render()
    {
        $tarifs = Tarif::latest()->paginate(10);

        return view('livewire.admin-tarifs', [
            'tarifs' => $tarifs,
        ]);
    }
}
