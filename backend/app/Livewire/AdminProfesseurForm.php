<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Professeur;
use Livewire\Attributes\On;
use Illuminate\Validation\Rule;

class AdminProfesseurForm extends Component
{
    public ?Professeur $professeur = null;
    public string $nom = '';
    public string $prenom = '';
    public string $email = '';
    public ?string $telephone = '';
    public ?string $biographie = '';
    public ?int $media_id = null;
    public bool $actif = true;

    protected function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('professeurs', 'email')->ignore($this->professeur?->id),
            ],
            'telephone' => 'nullable|string|max:20',
            'biographie' => 'nullable|string',
            'media_id' => 'nullable|exists:media,id',
            'actif' => 'boolean',
        ];
    }

    public function mount(?Professeur $professeur = null)
    {
        if ($professeur && $professeur->exists) {
            $this->professeur = $professeur;
            $this->nom = $professeur->nom;
            $this->prenom = $professeur->prenom;
            $this->email = $professeur->email;
            $this->telephone = $professeur->telephone;
            $this->biographie = $professeur->biographie;
            $this->media_id = $professeur->media_id;
            $this->actif = $professeur->actif ?? true;
        }
    }

    #[On('mediaSelected')]
    public function onMediaSelected($fieldName, $mediaId)
    {
        if ($fieldName === 'media_id') {
            $this->media_id = $mediaId;
        }
    }

    #[On('mediaRemoved')]
    public function onMediaRemoved($fieldName)
    {
        if ($fieldName === 'media_id') {
            $this->media_id = null;
        }
    }

    public function updatedEmail()
    {
        // Validation en temps réel de l'email
        $this->validateOnly('email');
    }

    public function save()
    {
        $this->validate();

        $data = [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'biographie' => $this->biographie,
            'media_id' => $this->media_id,
            'actif' => $this->actif,
        ];

        try {
            if ($this->professeur && $this->professeur->exists) {
                $this->professeur->update($data);
                $message = 'Professeur "' . $this->prenom . ' ' . $this->nom . '" mis à jour avec succès.';
            } else {
                Professeur::create($data);
                $message = 'Professeur "' . $this->prenom . ' ' . $this->nom . '" créé avec succès.';
            }

            session()->flash('success', $message);
            return redirect()->route('admin.professeurs');

        } catch (\Exception $e) {
            $this->addError('general', 'Une erreur est survenue lors de la sauvegarde. Veuillez réessayer.');
            return null;
        }
    }

    public function render()
    {
        return view('livewire.admin-professeur-form');
    }
}