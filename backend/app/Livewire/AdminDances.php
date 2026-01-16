<?php

namespace App\Livewire;

use App\Models\Dance;
use Livewire\Component;

class AdminDances extends Component
{
    public $dances;
    public $showForm = false;
    public $editingDance = null;

    // Champs du formulaire
    public $form = [
        'title' => '',
        'slug' => '',
        'description' => '',
        'history' => '',
        'tempo' => '',
        'style' => '',
        'level' => '',
        'ambiance' => '',
        'image' => '',
        'order' => 1,
        'active' => true,
    ];

    protected $rules = [
        'form.title' => 'required|string|max:255',
        'form.slug' => 'required|string|max:255|unique:dances,slug',
        'form.description' => 'required|string',
        'form.history' => 'nullable|string',
        'form.tempo' => 'nullable|string|max:255',
        'form.style' => 'nullable|string|max:255',
        'form.level' => 'nullable|string|max:255',
        'form.ambiance' => 'nullable|string|max:255',
        'form.image' => 'nullable|string|max:255',
        'form.order' => 'required|integer',
        'form.active' => 'boolean',
    ];

    public function mount()
    {
        $this->loadDances();
    }

    public function loadDances()
    {
        $this->dances = Dance::orderBy('order')->paginate(10);
    }

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
        if (!$this->showForm) {
            $this->editingDance = null;
            $this->resetForm();
        }
    }

    public function edit($danceId)
    {
        $this->editingDance = Dance::find($danceId);
        if ($this->editingDance) {
            $this->form = [
                'title' => $this->editingDance->title,
                'slug' => $this->editingDance->slug,
                'description' => $this->editingDance->description,
                'history' => $this->editingDance->history ?? '',
                'tempo' => $this->editingDance->tempo ?? '',
                'style' => $this->editingDance->style ?? '',
                'level' => $this->editingDance->level ?? '',
                'ambiance' => $this->editingDance->ambiance ?? '',
                'image' => $this->editingDance->image ?? '',
                'order' => $this->editingDance->order,
                'active' => $this->editingDance->active,
            ];
            $this->showForm = true;
        }
    }

    public function create()
    {
        $this->validate();

        Dance::create($this->form);

        session()->flash('message', 'Nouvelle danse créée avec succès!');
        $this->resetForm();
        $this->showForm = false;
        $this->loadDances();
    }

    public function update()
    {
        $this->validate([
            'form.slug' => 'required|string|max:255|unique:dances,slug,' . $this->editingDance->id,
        ]);

        $this->editingDance->update($this->form);

        session()->flash('message', 'Danse mise à jour avec succès!');
        $this->resetForm();
        $this->showForm = false;
        $this->editingDance = null;
        $this->loadDances();
    }

    public function delete($danceId)
    {
        $dance = Dance::find($danceId);
        if ($dance) {
            $dance->delete();
            session()->flash('message', 'Danse supprimée avec succès!');
            $this->loadDances();
        }
    }

    public function resetForm()
    {
        $this->form = [
            'title' => '',
            'slug' => '',
            'description' => '',
            'history' => '',
            'tempo' => '',
            'style' => '',
            'level' => '',
            'ambiance' => '',
            'image' => '',
            'order' => 1,
            'active' => true,
        ];
    }

    public function render()
    {
        $danses = Dance::orderBy('order')->paginate(10);

        return view('livewire.admin-dances', [
            'danses' => $danses,
        ]);
    }
}
