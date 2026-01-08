<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Dance;

class AdminDances extends Component
{
    public $dances;
    public $editing = false;
    public $selectedDance = null;
    
    // Champs du formulaire
    public $title = '';
    public $slug = '';
    public $description = '';
    public $history = '';
    public $tempo = '';
    public $style = '';
    public $level = '';
    public $ambiance = '';
    public $image = '';
    public $order = 1;
    public $active = true;

    protected $rules = [
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:dances,slug',
        'description' => 'required|string',
        'history' => 'nullable|string',
        'tempo' => 'nullable|string|max:255',
        'style' => 'nullable|string|max:255',
        'level' => 'nullable|string|max:255',
        'ambiance' => 'nullable|string|max:255',
        'image' => 'nullable|string|max:255',
        'order' => 'required|integer',
        'active' => 'boolean'
    ];

    public function mount()
    {
        $this->loadDances();
    }

    public function loadDances()
    {
        $this->dances = Dance::orderBy('order')->get();
    }

    public function startEdit($danceId)
    {
        $this->editing = true;
        $this->selectedDance = Dance::find($danceId);
        
        $this->title = $this->selectedDance->title;
        $this->slug = $this->selectedDance->slug;
        $this->description = $this->selectedDance->description;
        $this->history = $this->selectedDance->history ?? '';
        $this->tempo = $this->selectedDance->tempo ?? '';
        $this->style = $this->selectedDance->style ?? '';
        $this->level = $this->selectedDance->level ?? '';
        $this->ambiance = $this->selectedDance->ambiance ?? '';
        $this->image = $this->selectedDance->image ?? '';
        $this->order = $this->selectedDance->order;
        $this->active = $this->selectedDance->active;
    }

    public function cancelEdit()
    {
        $this->editing = false;
        $this->selectedDance = null;
        $this->resetFields();
    }

    public function saveDance()
    {
        $this->validate();
        
        if ($this->selectedDance) {
            // Mise à jour
            $this->selectedDance->update([
                'title' => $this->title,
                'slug' => $this->slug,
                'description' => $this->description,
                'history' => $this->history,
                'tempo' => $this->tempo,
                'style' => $this->style,
                'level' => $this->level,
                'ambiance' => $this->ambiance,
                'image' => $this->image,
                'order' => $this->order,
                'active' => $this->active
            ]);
            
            session()->flash('message', 'Danse mise à jour avec succès!');
        } else {
            // Création
            Dance::create([
                'title' => $this->title,
                'slug' => $this->slug,
                'description' => $this->description,
                'history' => $this->history,
                'tempo' => $this->tempo,
                'style' => $this->style,
                'level' => $this->level,
                'ambiance' => $this->ambiance,
                'image' => $this->image,
                'order' => $this->order,
                'active' => $this->active
            ]);
            
            session()->flash('message', 'Nouvelle danse créée avec succès!');
        }
        
        $this->cancelEdit();
        $this->loadDances();
    }

    public function deleteDance($danceId)
    {
        $dance = Dance::find($danceId);
        if ($dance) {
            $dance->delete();
            session()->flash('message', 'Danse supprimée avec succès!');
            $this->loadDances();
        }
    }

    public function resetFields()
    {
        $this->title = '';
        $this->slug = '';
        $this->description = '';
        $this->history = '';
        $this->tempo = '';
        $this->style = '';
        $this->level = '';
        $this->ambiance = '';
        $this->image = '';
        $this->order = 1;
        $this->active = true;
    }

    public function render()
    {
        return view('livewire.admin-dances');
    }
}