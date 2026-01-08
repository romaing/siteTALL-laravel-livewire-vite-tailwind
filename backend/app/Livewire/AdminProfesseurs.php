<?php

namespace App\Livewire;

use Livewire\Component;

class AdminProfesseurs extends Component
{
    public $showForm = false;
    
    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
    }

    public function render()
    {
        return view('livewire.admin-professeurs');
    }
}
