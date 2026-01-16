<?php

namespace App\Http\Controllers;

use App\Models\Slide;

class AdminSlidesController extends AdminCrudController
{
    public function __construct()
    {
        $config = [
            'model' => Slide::class,
            'model_variable' => 'slide',
            'model_param' => 'slide',
            'route_name' => 'slides',
            'title' => 'Gestion des Slides',
            'description' => 'Administrer les slides du carrousel',
            'table_title' => 'Liste des slides',
            'create_title' => 'Ajouter un Slide',
            'create_description' => 'Créez un nouveau slide pour le carrousel',
            'edit_title' => 'Modifier le Slide',
            'edit_description' => 'Modifiez les informations du slide sélectionné',
            'card_title' => 'Informations du slide',
            'edit_card_title' => 'Modifier les informations du slide',
            'add_button' => 'Ajouter un slide',
            'back_button' => 'Retour à la liste',
            'livewire_component' => 'admin-slide-form',
            'validation_rules' => [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'media_id' => 'nullable|exists:media,id',
                'button_text' => 'nullable|string|max:255',
                'button_link' => 'nullable|string|max:500',
                'background_color' => 'nullable|string|max:7',
                'active' => 'boolean',
                'order' => 'nullable|integer',
            ],
            'success_messages' => [
                'created' => 'Slide créé avec succès.',
                'updated' => 'Slide mis à jour avec succès.',
                'deleted' => 'Slide supprimé avec succès.',
            ],
            'delete_confirm' => 'Êtes-vous sûr de vouloir supprimer ce slide ?',
            'columns' => [
                [
                    'label' => 'Slide',
                    'image' => true,
                    'field' => 'title',
                ],
                [
                    'label' => 'Bouton',
                    'field' => 'button_text',
                ],
                [
                    'label' => 'Lien',
                    'field' => 'button_link',
                ],
                [
                    'label' => 'Ordre',
                    'field' => 'order',
                ],
                [
                    'label' => 'Statut',
                    'field' => 'active',
                    'format' => 'status',
                ],
            ],
            'empty_icon' => 'bi-images',
            'empty_title' => 'Aucun slide trouvé',
            'empty_description' => 'Commencez par ajouter votre premier slide.',
        ];

        parent::__construct($config);
    }

    // Override index to order by order field
    public function index()
    {
        $model = $this->config['model'];
        $items = $model::with('media')->orderBy('order')->paginate(15);

        $config = $this->config;
        $config['route'] = $this->config['route_name'];

        return view('admin.generic.index', compact('items', 'config'));
    }
}
