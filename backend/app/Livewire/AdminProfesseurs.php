<?php

namespace App\Livewire;

use App\Models\Professeur;
use Livewire\Component;

class AdminProfesseurs extends Component
{
    public $showForm = false;

    public $editingProfesseur = null;

    public $form = [
        'nom' => '',
        'prenom' => '',
        'email' => '',
        'telephone' => '',
        'biographie' => '',
        'photo_url' => '',
        'specialites' => [],
        'actif' => true,
    ];

    protected $rules = [
        'form.nom' => 'required|string|max:255',
        'form.prenom' => 'required|string|max:255',
        'form.email' => 'required|email|unique:professeurs,email',
        'form.telephone' => 'nullable|string|max:20',
        'form.biographie' => 'nullable|string',
        'form.photo_url' => 'nullable|url',
        'form.specialites' => 'nullable|array',
        'form.actif' => 'boolean',
    ];

    public function toggleForm()
    {
        $this->showForm = ! $this->showForm;
        if (! $this->showForm) {
            $this->editingProfesseur = null;
            $this->resetForm();
        }
    }

    public function edit($professeurId)
    {
        $professeur = Professeur::find($professeurId);
        if ($professeur) {
            $this->editingProfesseur = $professeur;
            $this->form = $professeur->toArray();
            $this->form['specialites'] = $professeur->specialites ?? [];
            $this->showForm = true;
        }
    }

    public function create()
    {
        $this->validate([
            'form.nom' => 'required|string|max:255',
            'form.prenom' => 'required|string|max:255',
            'form.email' => 'required|email|unique:professeurs,email',
            'form.telephone' => 'nullable|string|max:20',
            'form.biographie' => 'nullable|string',
            'form.photo_url' => 'nullable|url',
            'form.specialites' => 'nullable|array',
            'form.actif' => 'boolean',
        ]);

        Professeur::create($this->form);

        session()->flash('message', 'Professeur créé avec succès.');
        $this->toggleForm();
    }

    public function update()
    {
        $this->validate([
            'form.nom' => 'required|string|max:255',
            'form.prenom' => 'required|string|max:255',
            'form.email' => 'required|email|unique:professeurs,email,'.$this->editingProfesseur->id,
            'form.telephone' => 'nullable|string|max:20',
            'form.biographie' => 'nullable|string',
            'form.photo_url' => 'nullable|url',
            'form.specialites' => 'nullable|array',
            'form.actif' => 'boolean',
        ]);

        if ($this->editingProfesseur) {
            $this->editingProfesseur->update($this->form);

            session()->flash('message', 'Professeur modifié avec succès.');
            $this->toggleForm();
        }
    }

    public function delete($professeurId)
    {
        $professeur = Professeur::find($professeurId);
        if ($professeur) {
            $professeur->delete();
            session()->flash('message', 'Professeur supprimé avec succès.');
        }
    }

    private function resetForm()
    {
        $this->form = [
            'nom' => '',
            'prenom' => '',
            'email' => '',
            'telephone' => '',
            'biographie' => '',
            'photo_url' => '',
            'specialites' => [],
            'actif' => true,
        ];
    }

    public function render()
    {
        $professeurs = Professeur::paginate(10);

        return view('livewire.admin-professeurs', [
            'professeurs' => $professeurs,
        ]);
    }
}
