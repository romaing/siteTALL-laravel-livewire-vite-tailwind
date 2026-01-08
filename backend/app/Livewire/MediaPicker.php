<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Media;

class MediaPicker extends Component
{
    public $showModal = false;
    public $selectedMedia = null;
    public $fieldName = 'image'; // Nom du champ pour émettre l'événement

    protected $listeners = ['openMediaPicker' => 'openModal'];

    public function mount($fieldName = 'image', $currentMediaId = null)
    {
        $this->fieldName = $fieldName;
        if ($currentMediaId) {
            $this->selectedMedia = \App\Models\Media::find($currentMediaId);
        }
    }

    public function openModal($currentMediaId = null)
    {
        $this->showModal = true;
        if ($currentMediaId) {
            $this->selectedMedia = Media::find($currentMediaId);
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function selectMedia($mediaId)
    {
        $this->selectedMedia = Media::find($mediaId);
        $this->emitUp('mediaSelected', $this->fieldName, $mediaId);
        $this->closeModal();
    }

    public function removeSelection()
    {
        $this->selectedMedia = null;
        $this->emitUp('mediaRemoved', $this->fieldName);
    }

    public function render()
    {
        $media = Media::images()->latest()->paginate(12);
        return view('livewire.media-picker', [
            'media' => $media
        ]);
    }
}
