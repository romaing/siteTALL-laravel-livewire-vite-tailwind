<?php

namespace App\Livewire;

use App\Models\Professeur;
use Livewire\Component;

class AdminProfesseurs extends Component
{
    public $showForm = false;

    public $editingProfesseur = null;

    public $showMediaPicker = false;

    public $selectedMedia = null;

    public $form = [
        'nom' => '',
        'prenom' => '',
        'email' => '',
        'telephone' => '',
        'biographie' => '',
        'media_id' => null,
        'specialites' => [],
        'actif' => true,
    ];

    protected $rules = [
        'form.nom' => 'required|string|max:255',
        'form.prenom' => 'required|string|max:255',
        'form.email' => 'required|email|unique:professeurs,email',
        'form.telephone' => 'nullable|string|max:20',
        'form.biographie' => 'nullable|string',
        'form.media_id' => 'nullable|exists:media,id',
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

    public function openMediaPicker()
    {
        $this->showMediaPicker = true;
    }

    public function closeMediaPicker()
    {
        $this->showMediaPicker = false;
    }

    public function selectMedia($mediaId)
    {
        $media = \App\Models\Media::find($mediaId);
        if ($media) {
            $this->form['media_id'] = $mediaId;
            $this->selectedMedia = $media;
            $this->closeMediaPicker();
        }
    }

    public function removeMedia()
    {
        $this->form['media_id'] = null;
        $this->selectedMedia = null;
    }

    public function edit($professeurId)
    {
        $professeur = Professeur::with('media')->find($professeurId);
        if ($professeur) {
            $this->editingProfesseur = $professeur;
            $this->form = $professeur->toArray();
            $this->form['specialites'] = $professeur->specialites ?? [];
            $this->selectedMedia = $professeur->media;
            $this->showForm = true;
        }
    }

    public function create()
    {
        $this->validate();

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
            'form.media_id' => 'nullable|exists:media,id',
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
            'media_id' => null,
            'specialites' => [],
            'actif' => true,
        ];
        $this->selectedMedia = null;
    }

    public function render()
    {
        $professeurs = Professeur::with('media')->paginate(10);

        return view('livewire.admin-professeurs', [
            'professeurs' => $professeurs,
        ]);
    }
}
