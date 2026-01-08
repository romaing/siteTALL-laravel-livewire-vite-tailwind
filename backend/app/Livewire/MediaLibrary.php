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

    protected $listeners = ['mediaSelected' => 'selectMedia'];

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

    public function deleteMedia($mediaId)
    {
        $media = Media::find($mediaId);
        if ($media) {
            $media->deleteFile();
            $media->delete();
            session()->flash('message', 'Média supprimé avec succès.');
            $this->emit('mediaDeleted');
        }
    }

    public function selectMedia($mediaId)
    {
        $this->selectedMedia = Media::find($mediaId);
    }

    public function render()
    {
        $media = Media::latest()->paginate(20);
        return view('livewire.media-library', [
            'media' => $media
        ]);
    }
}
