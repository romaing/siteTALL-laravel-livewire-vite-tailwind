<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Stage;
use App\Models\Professeur;
use Livewire\Attributes\On;

class AdminStageForm extends Component
{
    public ?Stage $stage = null;
    public string $titre = '';
    public ?string $description = '';
    public ?string $programme = '';
    public ?string $date_debut = '';
    public ?string $date_fin = '';
    public ?string $lieu = '';
    public ?string $adresse = '';
    public ?string $ville = '';
    public ?string $code_postal = '';
    public ?int $capacite = null;
    public ?int $places_disponibles = null;
    public ?float $prix = null;
    public ?string $niveau = '';
    public ?array $types_danse = [];
    public ?int $media_id = null;
    public ?string $statut = 'brouillon';
    public ?bool $hebergement_disponible = false;
    public ?string $infos_hebergement = '';
    public ?bool $repas_inclus = false;
    public ?string $infos_repas = '';
    public ?int $professeur_id = null;

    protected $rules = [
        'titre' => 'required|string|max:255',
        'description' => 'nullable|string',
        'programme' => 'nullable|string',
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after_or_equal:date_debut',
        'lieu' => 'nullable|string|max:255',
        'adresse' => 'nullable|string|max:255',
        'ville' => 'nullable|string|max:255',
        'code_postal' => 'nullable|string|max:10',
        'capacite' => 'nullable|integer|min:1',
        'places_disponibles' => 'nullable|integer|min:0',
        'prix' => 'nullable|numeric|min:0',
        'niveau' => 'nullable|string|max:255',
        'types_danse' => 'nullable|array',
        'media_id' => 'nullable|exists:media,id',
        'statut' => 'required|in:brouillon,ouvert,complet,annule,termine',
        'hebergement_disponible' => 'boolean',
        'infos_hebergement' => 'nullable|string',
        'repas_inclus' => 'boolean',
        'infos_repas' => 'nullable|string',
        'professeur_id' => 'nullable|exists:professeurs,id',
    ];

    public function mount(?Stage $stage = null)
    {
        if ($stage && $stage->exists) {
            $this->stage = $stage;
            $this->titre = $stage->titre;
            $this->description = $stage->description;
            $this->programme = $stage->programme;
            $this->date_debut = $stage->date_debut?->format('Y-m-d');
            $this->date_fin = $stage->date_fin?->format('Y-m-d');
            $this->lieu = $stage->lieu;
            $this->adresse = $stage->adresse;
            $this->ville = $stage->ville;
            $this->code_postal = $stage->code_postal;
            $this->capacite = $stage->capacite;
            $this->places_disponibles = $stage->places_disponibles;
            $this->prix = $stage->prix;
            $this->niveau = $stage->niveau;
            $this->types_danse = $stage->types_danse ?? [];
            $this->media_id = $stage->media_id;
            $this->statut = $stage->statut;
            $this->hebergement_disponible = $stage->hebergement_disponible ?? false;
            $this->infos_hebergement = $stage->infos_hebergement;
            $this->repas_inclus = $stage->repas_inclus ?? false;
            $this->infos_repas = $stage->infos_repas;
            $this->professeur_id = $stage->professeur_id;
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
            'programme' => $this->programme,
            'date_debut' => $this->date_debut,
            'date_fin' => $this->date_fin,
            'lieu' => $this->lieu,
            'adresse' => $this->adresse,
            'ville' => $this->ville,
            'code_postal' => $this->code_postal,
            'capacite' => $this->capacite,
            'places_disponibles' => $this->places_disponibles,
            'prix' => $this->prix,
            'niveau' => $this->niveau,
            'types_danse' => $this->types_danse,
            'media_id' => $this->media_id,
            'statut' => $this->statut,
            'hebergement_disponible' => $this->hebergement_disponible,
            'infos_hebergement' => $this->infos_hebergement,
            'repas_inclus' => $this->repas_inclus,
            'infos_repas' => $this->infos_repas,
            'professeur_id' => $this->professeur_id,
        ];

        try {
            if ($this->stage && $this->stage->exists) {
                $this->stage->update($data);
                $message = 'Stage "' . $this->titre . '" mis à jour avec succès.';
            } else {
                Stage::create($data);
                $message = 'Stage "' . $this->titre . '" créé avec succès.';
            }

            session()->flash('success', $message);
            return redirect()->route('admin.stages');

        } catch (\Exception $e) {
            $this->addError('general', 'Une erreur est survenue lors de la sauvegarde. Veuillez réessayer.');
            return null;
        }
    }

    public function render()
    {
        $professeurs = Professeur::actif()->orderBy('nom')->get();
        return view('livewire.admin-stage-form', compact('professeurs'));
    }
}