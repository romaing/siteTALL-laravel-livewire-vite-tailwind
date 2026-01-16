<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Media;

class MediaPicker extends Component
{
    public $showModal = false;
    public $selectedMedia = null;
    public $fieldName = 'image'; // Nom du champ pour émettre l'événement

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

    #[On('openMediaPicker')]
    public function onOpenMediaPicker($currentMediaId = null)
    {
        $this->openModal($currentMediaId);
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function selectMedia($mediaId)
    {
        $this->selectedMedia = Media::find($mediaId);
        $this->dispatch('mediaSelected', fieldName: $this->fieldName, mediaId: $mediaId);
        $this->closeModal();
    }

    public function removeSelection()
    {
        $this->selectedMedia = null;
        $this->dispatch('mediaRemoved', fieldName: $this->fieldName);
    }

    public function render()
    {
        $media = Media::images()->latest()->take(12)->get();
        return view('livewire.media-picker', [
            'media' => $media
        ]);
    }
}
