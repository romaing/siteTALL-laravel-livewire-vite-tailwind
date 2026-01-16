<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Dance;
use Livewire\Attributes\On;
use Illuminate\Support\Str;

class AdminDanceForm extends Component
{
    public ?Dance $dance = null;
    public string $title = '';
    public string $slug = '';
    public ?string $description = '';
    public ?string $history = '';
    public ?array $characteristics = [];
    public ?array $program = [];
    public ?string $image = '';
    public ?int $media_id = null;
    public ?string $tempo = '';
    public ?string $style = '';
    public ?string $level = '';
    public ?string $ambiance = '';
    public bool $active = true;
    public ?int $order = 0;

    protected $rules = [
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:dances,slug',
        'description' => 'nullable|string',
        'history' => 'nullable|string',
        'characteristics' => 'nullable|array',
        'program' => 'nullable|array',
        'image' => 'nullable|string|max:255',
        'media_id' => 'nullable|exists:media,id',
        'tempo' => 'nullable|string|max:255',
        'style' => 'nullable|string|max:255',
        'level' => 'nullable|string|max:255',
        'ambiance' => 'nullable|string|max:255',
        'active' => 'boolean',
        'order' => 'nullable|integer|min:0',
    ];

    public function mount(?Dance $dance = null)
    {
        if ($dance && $dance->exists) {
            $this->dance = $dance;
            $this->title = $dance->title;
            $this->slug = $dance->slug;
            $this->description = $dance->description;
            $this->history = $dance->history;
            $this->characteristics = $dance->characteristics ?? [];
            $this->program = $dance->program ?? [];
            $this->image = $dance->image;
            $this->media_id = $dance->media_id;
            $this->tempo = $dance->tempo;
            $this->style = $dance->style;
            $this->level = $dance->level;
            $this->ambiance = $dance->ambiance;
            $this->active = $dance->active ?? true;
            $this->order = $dance->order ?? 0;

            // Update validation rule for slug uniqueness
            $this->rules['slug'] = 'required|string|max:255|unique:dances,slug,' . $dance->id;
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

    public function updatedTitle()
    {
        // Auto-generate slug from title
        if (empty($this->slug) || $this->slug === Str::slug($this->title, '-')) {
            $this->slug = Str::slug($this->title, '-');
        }
    }

    // Helper methods for characteristics and program (simplified)
    public function addCharacteristic()
    {
        $this->characteristics[] = '';
    }

    public function removeCharacteristic($index)
    {
        unset($this->characteristics[$index]);
        $this->characteristics = array_values($this->characteristics);
    }

    public function addProgramItem()
    {
        $this->program[] = '';
    }

    public function removeProgramItem($index)
    {
        unset($this->program[$index]);
        $this->program = array_values($this->program);
    }

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'history' => $this->history,
            'characteristics' => $this->characteristics,
            'program' => $this->program,
            'image' => $this->image,
            'media_id' => $this->media_id,
            'tempo' => $this->tempo,
            'style' => $this->style,
            'level' => $this->level,
            'ambiance' => $this->ambiance,
            'active' => $this->active,
            'order' => $this->order,
        ];

        try {
            if ($this->dance && $this->dance->exists) {
                $this->dance->update($data);
                $message = 'Danse "' . $this->title . '" mise à jour avec succès.';
            } else {
                Dance::create($data);
                $message = 'Danse "' . $this->title . '" créée avec succès.';
            }

            session()->flash('success', $message);
            return redirect()->route('admin.danses');

        } catch (\Exception $e) {
            $this->addError('general', 'Une erreur est survenue lors de la sauvegarde. Veuillez réessayer.');
            return null;
        }
    }

    public function render()
    {
        return view('livewire.admin-dance-form');
    }
}