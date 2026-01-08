<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class MediaLibrary extends Component
{
    use WithFileUploads;

    public $files = [];
    public $selectedMedia = null;
    public $showUploadForm = false;
    public $showEditModal = false;
    public $editingMedia = null;
    public $activeCollection = 'all';
    public $showAddCollectionModal = false;

    public $editForm = [
        'name' => '',
        'collection' => '',
    ];

    public $newCollectionName = '';

    protected $listeners = ['mediaSelected' => 'selectMedia'];

    public function openEditModal($mediaId)
    {
        $media = Media::find($mediaId);
        if ($media) {
            $this->editingMedia = $media;
            $this->editForm = [
                'name' => $media->name,
                'collection' => $media->collection,
            ];
            $this->showEditModal = true;
        }
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingMedia = null;
        $this->resetEditForm();
    }

    public function updateMedia()
    {
        $this->validate([
            'editForm.name' => 'required|string|max:255',
            'editForm.collection' => 'nullable|string|max:255',
        ]);

        if ($this->editingMedia) {
            $this->editingMedia->update($this->editForm);
            session()->flash('message', 'Média modifié avec succès.');
            $this->closeEditModal();
        }
    }

    private function resetEditForm()
    {
        $this->editForm = [
            'name' => '',
            'collection' => '',
        ];
    }

    public function deleteMedia($mediaId)
    {
        $media = Media::find($mediaId);
        if ($media) {
            // Vérifier si le média est utilisé par un professeur
            $usedByProfesseur = \App\Models\Professeur::where('media_id', $mediaId)->exists();

            if ($usedByProfesseur) {
                session()->flash('error', 'Ce média est utilisé par un professeur et ne peut pas être supprimé.');
                return;
            }

            $media->deleteFile();
            $media->delete();
            session()->flash('message', 'Média supprimé avec succès.');
        }
    }

    public function setActiveCollection($collection)
    {
        $this->activeCollection = $collection;
    }

    public function openAddCollectionModal()
    {
        $this->showAddCollectionModal = true;
        $this->newCollectionName = '';
    }

    public function closeAddCollectionModal()
    {
        $this->showAddCollectionModal = false;
        $this->newCollectionName = '';
    }

    public function addCollection()
    {
        $this->validate([
            'newCollectionName' => 'required|string|max:255|unique:media,collection',
        ]);

        // Créer une collection vide n'a pas de sens, mais on peut juste fermer la modal
        // Les collections sont créées implicitement quand on assigne un média à une collection
        session()->flash('message', 'Collection créée. Vous pouvez maintenant l\'utiliser lors de l\'édition des médias.');
        $this->closeAddCollectionModal();
    }

    public function mount()
    {
        $this->loadMedia();
    }

    public function loadMedia()
    {
        // Cette méthode sera appelée depuis le parent
    }

    public function updatedFiles()
    {
        $this->validate([
            'files.*' => 'required|file|max:5120|mimes:jpeg,jpg,png,gif,webp,svg', // 5MB max
        ]);

        foreach ($this->files as $file) {
            $this->storeFile($file);
        }

        $this->files = [];
        $this->showUploadForm = false;
        session()->flash('message', 'Fichiers uploadés avec succès.');
        $this->emit('mediaUploaded');
    }

    private function storeFile($file)
    {
        $originalName = $file->getClientOriginalName();
        $fileName = time() . '_' . $originalName;
        $path = $file->storeAs('media', $fileName, 'public');

        Media::create([
            'name' => pathinfo($originalName, PATHINFO_FILENAME),
            'file_name' => $fileName,
            'mime_type' => $file->getMimeType(),
            'path' => $path,
            'disk' => 'public',
            'file_size' => $file->getSize(),
            'collection' => 'images',
            'metadata' => [
                'original_name' => $originalName,
                'extension' => $file->getClientOriginalExtension(),
            ]
        ]);
    }

    public function render()
    {
        $query = Media::latest();

        if ($this->activeCollection !== 'all') {
            $query->where('collection', $this->activeCollection);
        }

        $media = $query->paginate(20);

        // Récupérer toutes les collections existantes
        $collections = Media::distinct('collection')
            ->whereNotNull('collection')
            ->pluck('collection')
            ->sort()
            ->values();

        return view('livewire.media-library', [
            'media' => $media,
            'collections' => $collections
        ]);
    }
}
