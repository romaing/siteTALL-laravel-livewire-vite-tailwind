<?php

namespace App\Http\Controllers;

use App\Models\Professeur;

class AdminProfesseursController extends AdminCrudController
{
    public function __construct()
    {
        $config = [
            'model' => Professeur::class,
            'model_variable' => 'professeur',
            'model_param' => 'professeur',
            'route_name' => 'professeurs',
            'title' => 'Gestion des Professeurs',
            'description' => 'Administrer les professeurs de danse',
            'table_title' => 'Liste des professeurs',
            'create_title' => 'Ajouter un Professeur',
            'create_description' => 'Créez un nouveau profil de professeur',
            'edit_title' => 'Modifier le Professeur',
            'edit_description' => 'Modifiez les informations du professeur sélectionné',
            'card_title' => 'Informations du professeur',
            'edit_card_title' => 'Modifier les informations du professeur',
            'add_button' => 'Ajouter un professeur',
            'back_button' => 'Retour à la liste',
            'livewire_component' => 'admin-professeur-form',
            'validation_rules' => [
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|unique:professeurs,email',
                'telephone' => 'nullable|string|max:20',
                'biographie' => 'nullable|string',
                'media_id' => 'nullable|exists:media,id',
                'specialites' => 'nullable|array',
                'actif' => 'boolean',
            ],
            'success_messages' => [
                'created' => 'Professeur créé avec succès.',
                'updated' => 'Professeur mis à jour avec succès.',
                'deleted' => 'Professeur supprimé avec succès.',
            ],
            'delete_confirm' => 'Êtes-vous sûr de vouloir supprimer ce professeur ?',
            'columns' => [
                [
                    'label' => 'Photo',
                    'image' => true,
                    'field' => null,
                    'format' => 'image_only',
                ],
                [
                    'label' => 'Nom',
                    'field' => 'nom',
                    'format' => 'name',
                ],
                [
                    'label' => 'Email',
                    'field' => 'email',
                ],
                [
                    'label' => 'Téléphone',
                    'field' => 'telephone',
                ],
                [
                    'label' => 'Spécialités',
                    'field' => 'specialites',
                    'format' => 'array',
                ],
                [
                    'label' => 'Statut',
                    'field' => 'actif',
                    'format' => 'status',
                ],
            ],
            'empty_icon' => 'bi-people',
            'empty_title' => 'Aucun professeur trouvé',
            'empty_description' => 'Commencez par ajouter votre premier professeur.',
        ];

        parent::__construct($config);
    }
}