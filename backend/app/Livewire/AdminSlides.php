<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Slide;

class AdminSlides extends Component
{
    public $showForm = false;
    public $editingSlide = null;
    public $pendingOrderData = null;
    public $selectedMediaId = null;

    public $form = [
        'title' => '',
        'description' => '',
        'image_url' => '',
        'badge' => '',
        'button_text' => 'En savoir plus',
        'button_link' => '#',
        'background_color' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
        'order' => 0,
        'active' => true
    ];

    protected $rules = [
        'form.title' => 'required|string|max:255',
        'form.description' => 'required|string|max:1000',
        'form.image_url' => 'nullable|string',
        'form.badge' => 'nullable|string|max:100',
        'form.button_text' => 'required|string|max:100',
        'form.button_link' => 'required|string|max:500',
        'form.background_color' => 'required|string|max:500',
        'form.order' => 'integer|min:0',
        'form.active' => 'boolean'
    ];

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
        if (!$this->showForm) {
            $this->editingSlide = null;
            $this->resetForm();
        }
    }

    public function edit($slideId)
    {
        $slide = Slide::find($slideId);
        if ($slide) {
            $this->editingSlide = $slide;
            $this->form = $slide->toArray();

            // Trouver le média correspondant si l'image existe
            if ($slide->image_url) {
                $media = \App\Models\Media::where('path', $slide->image_url)->first();
                if ($media) {
                    $this->selectedMediaId = $media->id;
                }
            }

            $this->showForm = true;
        }
    }

    public function create()
    {
        $this->validate();

        // Utiliser le média sélectionné s'il y en a un
        if ($this->selectedMediaId) {
            $media = \App\Models\Media::find($this->selectedMediaId);
            if ($media) {
                $this->form['image_url'] = $media->path;
            }
        }

        Slide::create($this->form);

        session()->flash('message', 'Slide créé avec succès.');
        $this->resetMediaSelection();
        $this->toggleForm();
    }

    public function update()
    {
        $this->validate();

        if ($this->editingSlide) {
            // Utiliser le média sélectionné s'il y en a un
            if ($this->selectedMediaId) {
                $media = \App\Models\Media::find($this->selectedMediaId);
                if ($media) {
                    $this->form['image_url'] = $media->path;
                }
            }

            $this->editingSlide->update($this->form);

            session()->flash('message', 'Slide modifié avec succès.');
            $this->resetMediaSelection();
            $this->toggleForm();
        }
    }

    public function delete($slideId)
    {
        $slide = Slide::find($slideId);
        if ($slide) {
            $slide->delete();
            session()->flash('message', 'Slide supprimé avec succès.');
        }
    }



    public function updateOrder($slides)
    {
        // Log très visible
        \Illuminate\Support\Facades\Log::emergency('🚨 UPDATE ORDER CALLED!');
        \Illuminate\Support\Facades\Log::emergency('Slides data:', $slides);

        try {
            foreach ($slides as $slideData) {
                $slide = Slide::find($slideData['id']);
                if ($slide) {
                    \Illuminate\Support\Facades\Log::emergency("Updating slide {$slideData['id']} to order {$slideData['order']}");
                    $slide->update(['order' => $slideData['order']]);
                } else {
                    \Illuminate\Support\Facades\Log::emergency("❌ Slide {$slideData['id']} not found!");
                }
            }

            // Vérifier l'ordre après mise à jour
            $updatedSlides = Slide::orderBy('order')->get();
            \Illuminate\Support\Facades\Log::emergency('✅ Final order:', $updatedSlides->pluck('title', 'order')->toArray());

            session()->flash('message', 'Ordre des slides mis à jour avec succès.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::emergency('💥 Error updating order:', ['error' => $e->getMessage()]);
            session()->flash('error', 'Erreur lors de la mise à jour de l\'ordre.');
        }
    }

    public function mediaSelected($fieldName, $mediaId)
    {
        if ($fieldName === 'image') {
            $this->selectedMediaId = $mediaId;
        }
    }

    public function mediaRemoved($fieldName)
    {
        if ($fieldName === 'image') {
            $this->selectedMediaId = null;
            $this->form['image_url'] = '';
        }
    }

    private function resetForm()
    {
        $this->form = [
            'title' => '',
            'description' => '',
            'image_url' => '',
            'badge' => '',
            'button_text' => 'En savoir plus',
            'button_link' => '#',
            'background_color' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'order' => 0,
            'active' => true
        ];
        $this->resetMediaSelection();
    }

    private function resetMediaSelection()
    {
        $this->selectedMediaId = null;
    }

    public function updatedPendingOrderData($value)
    {
        if (!empty($value)) {
            $orderData = json_decode($value, true);
            if ($orderData) {
                file_put_contents(storage_path('logs/slides_debug.log'),
                    date('Y-m-d H:i:s') . ' - ORDER RECEIVED: ' . json_encode($orderData) . PHP_EOL,
                    FILE_APPEND);

                \Illuminate\Support\Facades\Log::info('SLIDES ORDER UPDATE:', $orderData);
                $this->updateOrder($orderData);
                $this->pendingOrderData = '';
            }
        }
    }

    public function render()
    {
        $slides = Slide::ordered()->get();

        return view('livewire.admin-slides', [
            'slides' => $slides
        ]);
    }

    public function testConnection()
    {
        session()->flash('message', 'Connexion Livewire OK! ' . now());
    }

    public function testAjax()
    {
        file_put_contents(storage_path('logs/slides_debug.log'),
            date('Y-m-d H:i:s') . ' - TEST AJAX CALLED' . PHP_EOL,
            FILE_APPEND);

        session()->flash('message', 'Test AJAX exécuté - vérifiez les logs');
    }

    public function forceUpdateOrder()
    {
        // Méthode de secours pour mettre à jour l'ordre manuellement
        $slides = Slide::orderBy('order')->get();

        // Recréer l'ordre basé sur la position actuelle
        foreach ($slides as $index => $slide) {
            $slide->update(['order' => $index]);
        }

        session()->flash('message', 'Ordre des slides sauvegardé manuellement.');
    }
}
