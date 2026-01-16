<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\Http\Request;

class AdminStagesController extends AdminCrudController
{
    public function __construct()
    {
        $config = [
            'model' => Stage::class,
            'model_variable' => 'stage',
            'model_param' => 'stage',
            'route_name' => 'stages',
            'title' => 'Gestion des Stages',
            'description' => 'Administrer les stages de danse',
            'table_title' => 'Liste des stages',
            'create_title' => 'Ajouter un Stage',
            'create_description' => 'Créez un nouveau stage',
            'edit_title' => 'Modifier le Stage',
            'edit_description' => 'Modifiez les informations du stage sélectionné',
            'card_title' => 'Informations du stage',
            'edit_card_title' => 'Modifier les informations du stage',
            'add_button' => 'Ajouter un stage',
            'back_button' => 'Retour à la liste',
            'livewire_component' => 'admin-stage-form',
            'validation_rules' => [
                'titre' => 'required|string|max:255',
                'description' => 'nullable|string',
                'date_debut' => 'required|date',
                'date_fin' => 'required|date|after_or_equal:date_debut',
                'heure_debut' => 'nullable|date_format:H:i',
                'heure_fin' => 'nullable|date_format:H:i',
                'lieu' => 'required|string|max:255',
                'adresse' => 'nullable|string|max:255',
                'ville' => 'nullable|string|max:100',
                'code_postal' => 'nullable|string|max:10',
                'capacite' => 'required|integer|min:1',
                'prix' => 'required|numeric|min:0',
                'niveau' => 'required|string',
                'types_danse' => 'nullable|string',
                'statut' => 'required|string',
                'hebergement_disponible' => 'nullable|boolean',
                'repas_inclus' => 'nullable|boolean',
                'media_id' => 'nullable|exists:media,id',
            ],
            'success_messages' => [
                'created' => 'Stage créé avec succès.',
                'updated' => 'Stage mis à jour avec succès.',
                'deleted' => 'Stage supprimé avec succès.',
            ],
            'delete_confirm' => 'Êtes-vous sûr de vouloir supprimer ce stage ?',
            'columns' => [
                [
                    'label' => 'Titre',
                    'field' => 'titre',
                ],
                [
                    'label' => 'Dates',
                    'field' => 'date_debut',
                    'format' => 'date_range',
                ],
                [
                    'label' => 'Lieu',
                    'field' => 'lieu',
                ],
                [
                    'label' => 'Prix',
                    'field' => 'prix',
                    'format' => 'currency',
                ],
                [
                    'label' => 'Places',
                    'field' => 'capacite',
                ],
                [
                    'label' => 'Niveau',
                    'field' => 'niveau',
                ],
                [
                    'label' => 'Statut',
                    'field' => 'statut',
                    'format' => 'status',
                ],
            ],
            'empty_icon' => 'bi-calendar-event',
            'empty_title' => 'Aucun stage trouvé',
            'empty_description' => 'Commencez par ajouter votre premier stage.',
        ];

        parent::__construct($config);
    }

    // Override store method to handle places_disponibles calculation
    public function store(Request $request)
    {
        $data = $request->all();
        $data['places_disponibles'] = $data['capacite']; // Initialement, places_disponibles = capacite

        $request->merge($data);
        return parent::store($request);
    }

    // Override update method to handle places_disponibles calculation
    public function update(Request $request, $id)
    {
        $data = $request->all();
        $data['places_disponibles'] = $data['capacite']; // Recalculer les places disponibles

        $request->merge($data);
        return parent::update($request, $id);
    }
}
