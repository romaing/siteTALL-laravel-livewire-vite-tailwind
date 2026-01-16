<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cours;
use App\Models\Professeur;
use Livewire\Attributes\On;

class AdminCoursForm extends Component
{
    public ?Cours $cour = null;
    public string $titre = '';
    public ?string $description = '';
    public ?string $type_danse = '';
    public ?string $niveau = '';
    public ?string $jour_semaine = '';
    public ?string $heure_debut = '';
    public ?string $heure_fin = '';
    public ?string $lieu = '';
    public ?string $adresse = '';
    public ?string $ville = '';
    public ?string $code_postal = '';
    public ?float $prix_mensuel = null;
    public ?float $prix_essai = null;
    public ?int $media_id = null;
    public bool $actif = true;
    public ?array $professeurs_selectionnes = [];

    protected $rules = [
        'titre' => 'required|string|max:255',
        'description' => 'nullable|string',
        'type_danse' => 'nullable|string|max:255',
        'niveau' => 'nullable|string|max:255',
        'jour_semaine' => 'nullable|string|max:255',
        'heure_debut' => 'nullable|date_format:H:i',
        'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
        'lieu' => 'nullable|string|max:255',
        'adresse' => 'nullable|string|max:255',
        'ville' => 'nullable|string|max:255',
        'code_postal' => 'nullable|string|max:10',
        'prix_mensuel' => 'nullable|numeric|min:0',
        'prix_essai' => 'nullable|numeric|min:0',
        'media_id' => 'nullable|exists:media,id',
        'actif' => 'boolean',
        'professeurs_selectionnes' => 'nullable|array',
        'professeurs_selectionnes.*' => 'exists:professeurs,id',
    ];

    public function mount(?Cours $cour = null)
    {
        if ($cour && $cour->exists) {
            $this->cour = $cour;
            $this->titre = $cour->titre;
            $this->description = $cour->description;
            $this->type_danse = $cour->type_danse;
            $this->niveau = $cour->niveau;
            $this->jour_semaine = $cour->jour_semaine;
            $this->heure_debut = $cour->heure_debut?->format('H:i');
            $this->heure_fin = $cour->heure_fin?->format('H:i');
            $this->lieu = $cour->lieu;
            $this->adresse = $cour->adresse;
            $this->ville = $cour->ville;
            $this->code_postal = $cour->code_postal;
            $this->prix_mensuel = $cour->prix_mensuel;
            $this->prix_essai = $cour->prix_essai;
            $this->media_id = $cour->media_id;
            $this->actif = $cour->actif ?? true;
            $this->professeurs_selectionnes = $cour->professeurs->pluck('id')->toArray();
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

    public function save()
    {
        $this->validate();

        $data = [
            'titre' => $this->titre,
            'description' => $this->description,
            'type_danse' => $this->type_danse,
            'niveau' => $this->niveau,
            'jour_semaine' => $this->jour_semaine,
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin,
            'lieu' => $this->lieu,
            'adresse' => $this->adresse,
            'ville' => $this->ville,
            'code_postal' => $this->code_postal,
            'prix_mensuel' => $this->prix_mensuel,
            'prix_essai' => $this->prix_essai,
            'media_id' => $this->media_id,
            'actif' => $this->actif,
        ];

        try {
            if ($this->cour && $this->cour->exists) {
                $this->cour->update($data);
                // Mettre à jour les professeurs associés
                $this->cour->professeurs()->sync($this->professeurs_selectionnes ?? []);
                $message = 'Cours "' . $this->titre . '" mis à jour avec succès.';
            } else {
                $nouveauCour = Cours::create($data);
                // Associer les professeurs
                $nouveauCour->professeurs()->sync($this->professeurs_selectionnes ?? []);
                $message = 'Cours "' . $this->titre . '" créé avec succès.';
            }

            session()->flash('success', $message);
            return redirect()->route('admin.cours');

        } catch (\Exception $e) {
            $this->addError('general', 'Une erreur est survenue lors de la sauvegarde. Veuillez réessayer.');
            return null;
        }
    }

    public function render()
    {
        $professeurs = Professeur::actif()->orderBy('nom')->get();
        return view('livewire.admin-cours-form', compact('professeurs'));
    }
}