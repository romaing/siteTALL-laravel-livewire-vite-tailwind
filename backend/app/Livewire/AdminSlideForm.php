<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Slide;
use Livewire\Attributes\On;

class AdminSlideForm extends Component
{
    public ?Slide $slide = null;
    public string $title = '';
    public ?string $description = '';
    public ?int $media_id = null;
    public ?string $button_text = '';
    public ?string $button_link = '/cours';
    public ?string $background_color = '#000000';
    public bool $active = true;
    public ?int $order = 0;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'media_id' => 'nullable|exists:media,id',
        'button_text' => 'nullable|string|max:255',
        'button_link' => 'nullable|string|max:500',
        'background_color' => 'nullable|string',
        'active' => 'boolean',
        'order' => 'nullable|integer|min:0',
    ];

    public function mount(?Slide $slide = null)
    {
        if ($slide && $slide->exists) {
            $this->slide = $slide;
            $this->title = $slide->title;
            $this->description = $slide->description;
            $this->media_id = $slide->media_id;
            $this->button_text = $slide->button_text;
            $this->button_link = $slide->button_link;
            $this->background_color = $slide->background_color ?? '#000000';
            $this->active = $slide->active ?? true;
            $this->order = $slide->order ?? 0;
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
            'title' => $this->title,
            'description' => $this->description,
            'media_id' => $this->media_id,
            'button_text' => $this->button_text,
            'button_link' => $this->button_link,
            'background_color' => $this->background_color,
            'active' => $this->active,
            'order' => $this->order,
        ];

        try {
            if ($this->slide && $this->slide->exists) {
                $this->slide->update($data);
                $message = 'Slide "' . $this->title . '" mis à jour avec succès.';
            } else {
                Slide::create($data);
                $message = 'Slide "' . $this->title . '" créé avec succès.';
            }

            session()->flash('success', $message);
            return redirect()->route('admin.slides');

        } catch (\Exception $e) {
            $this->addError('general', 'Une erreur est survenue lors de la sauvegarde. Veuillez réessayer.');
            return null;
        }
    }

    public function render()
    {
        return view('livewire.admin-slide-form');
    }
}