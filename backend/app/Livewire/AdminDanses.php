<?php

namespace App\Livewire;

use App\Models\Dance;
use Livewire\Component;

class AdminDanses extends Component
{
    public $showForm = false;

    public $editingDance = null;

    public $form = [
        'slug' => '',
        'title' => '',
        'description' => '',
        'history' => '',
        'characteristics' => [],
        'program' => [],
        'image' => '',
        'tempo' => '',
        'style' => '',
        'level' => '',
        'ambiance' => '',
        'active' => true,
        'order' => 0,
    ];

    protected $rules = [
        'form.slug' => 'required|string|max:255|unique:dances,slug',
        'form.title' => 'required|string|max:255',
        'form.description' => 'required|string',
        'form.history' => 'nullable|string',
        'form.characteristics' => 'nullable|array',
        'form.program' => 'nullable|array',
        'form.image' => 'nullable|string|max:255',
        'form.tempo' => 'nullable|string|max:255',
        'form.style' => 'nullable|string|max:255',
        'form.level' => 'nullable|string|max:255',
        'form.ambiance' => 'nullable|string|max:255',
        'form.active' => 'boolean',
        'form.order' => 'integer|min:0',
    ];

    public function toggleForm()
    {
        $this->showForm = ! $this->showForm;
        if (! $this->showForm) {
            $this->editingDance = null;
            $this->resetForm();
        }
    }

    public function edit($danceId)
    {
        $dance = Dance::find($danceId);
        if ($dance) {
            $this->editingDance = $dance;
            $this->form = $dance->toArray();
            $this->form['characteristics'] = $dance->characteristics ?? [];
            $this->form['program'] = $dance->program ?? [];
            $this->showForm = true;
        }
    }

    public function create()
    {
        $this->validate([
            'form.slug' => 'required|string|max:255|unique:dances,slug',
            'form.title' => 'required|string|max:255',
            'form.description' => 'required|string',
            'form.history' => 'nullable|string',
            'form.characteristics' => 'nullable|array',
            'form.program' => 'nullable|array',
            'form.image' => 'nullable|string|max:255',
            'form.tempo' => 'nullable|string|max:255',
            'form.style' => 'nullable|string|max:255',
            'form.level' => 'nullable|string|max:255',
            'form.ambiance' => 'nullable|string|max:255',
            'form.active' => 'boolean',
            'form.order' => 'integer|min:0',
        ]);

        Dance::create($this->form);

        session()->flash('message', 'Danse créée avec succès.');
        $this->toggleForm();
    }

    public function update()
    {
        $this->validate([
            'form.slug' => 'required|string|max:255|unique:dances,slug,'.$this->editingDance->id,
            'form.title' => 'required|string|max:255',
            'form.description' => 'required|string',
            'form.history' => 'nullable|string',
            'form.characteristics' => 'nullable|array',
            'form.program' => 'nullable|array',
            'form.image' => 'nullable|string|max:255',
            'form.tempo' => 'nullable|string|max:255',
            'form.style' => 'nullable|string|max:255',
            'form.level' => 'nullable|string|max:255',
            'form.ambiance' => 'nullable|string|max:255',
            'form.active' => 'boolean',
            'form.order' => 'integer|min:0',
        ]);

        if ($this->editingDance) {
            $this->editingDance->update($this->form);

            session()->flash('message', 'Danse modifiée avec succès.');
            $this->toggleForm();
        }
    }

    public function delete($danceId)
    {
        $dance = Dance::find($danceId);
        if ($dance) {
            $dance->delete();
            session()->flash('message', 'Danse supprimée avec succès.');
        }
    }

    private function resetForm()
    {
        $this->form = [
            'slug' => '',
            'title' => '',
            'description' => '',
            'history' => '',
            'characteristics' => [],
            'program' => [],
            'image' => '',
            'tempo' => '',
            'style' => '',
            'level' => '',
            'ambiance' => '',
            'active' => true,
            'order' => 0,
        ];
    }

    public function render()
    {
        $danses = Dance::orderBy('order')->paginate(10);

        return view('livewire.admin-danses', [
            'danses' => $danses,
        ]);
    }
}
