<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Faq;
use Illuminate\Support\Facades\DB;

class AdminFaq extends Component
{
    public $showForm = false;
    public $editingFaq = null;
    public $pendingOrderData = null;
    public $showEmojiPicker = false;
    public $tempIcon = ''; // Propriété temporaire pour l'emoji

    public $form = [
        'question' => '',
        'answer' => '',
        'icon' => '',
        'order' => 0,
        'active' => true
    ];

    protected $rules = [
        'form.question' => 'required|string|max:255',
        'form.answer' => 'required|string|max:2000',
        'form.icon' => 'nullable|string|max:50',
        'form.order' => 'integer|min:0',
        'form.active' => 'boolean'
    ];

    public function updatedTempIcon($value)
    {
        $this->form['icon'] = $value;
    }

    public function toggleForm()
    {
        $this->showForm = !$this->showForm;
        if (!$this->showForm) {
            $this->editingFaq = null;
            $this->resetForm();
        }
    }

    public function edit($faqId)
    {
        $faq = Faq::find($faqId);
        if ($faq) {
            $this->editingFaq = $faq;
            $this->form = $faq->toArray();
            $this->tempIcon = $faq->icon ?: ''; // Synchroniser tempIcon

            $this->showForm = true;
        }
    }

    public function create()
    {
        $this->validate();

        // S'assurer que l'icône est bien dans le form
        $this->form['icon'] = $this->tempIcon ?: $this->form['icon'];

        Faq::create($this->form);

        session()->flash('message', 'Question FAQ créée avec succès.');
        $this->resetForm();
        $this->toggleForm();
    }

    public function update()
    {
        $this->validate();

        if ($this->editingFaq) {
            // S'assurer que l'icône est bien dans le form
            $this->form['icon'] = $this->tempIcon ?: $this->form['icon'];

            $this->editingFaq->update($this->form);

            session()->flash('message', 'Question FAQ modifiée avec succès.');
            $this->resetForm();
            $this->toggleForm();
        }
    }

    public function delete($faqId)
    {
        $faq = Faq::find($faqId);
        if ($faq) {
            $faq->delete();
            session()->flash('message', 'Question FAQ supprimée avec succès.');
        }
    }

    public function toggleEmojiPicker()
    {
        $this->showEmojiPicker = !$this->showEmojiPicker;
    }

    public function selectEmoji($emoji)
    {
        // Mettre à jour tempIcon en premier (ce qui déclenchera updatedTempIcon)
        $this->tempIcon = $emoji;

        $this->showEmojiPicker = false;
    }

    public function toggleActive($faqId)
    {
        $faq = Faq::find($faqId);
        if ($faq) {
            $faq->update(['active' => !$faq->active]);
            session()->flash('message', 'Statut de la question FAQ mis à jour.');
        }
    }

    public function updateOrder($faqs)
    {
        try {
            foreach ($faqs as $faqData) {
                $faq = Faq::find($faqData['id']);
                if ($faq) {
                    $faq->update(['order' => $faqData['order']]);
                }
            }
            session()->flash('message', 'Ordre des questions FAQ mis à jour.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erreur lors de la mise à jour de l\'ordre.');
        }
    }

    public function updatedPendingOrderData($value)
    {
        if (!empty($value)) {
            $orderData = json_decode($value, true);
            if ($orderData) {
                $this->updateOrder($orderData);
                $this->pendingOrderData = '';
            }
        }
    }

    private function resetForm()
    {
        $this->form = [
            'question' => '',
            'answer' => '',
            'icon' => '',
            'order' => Faq::max('order') + 1,
            'active' => true
        ];
    }

    public function render()
    {
        $faqs = Faq::orderBy('order')->paginate(10);
        return view('livewire.admin-faq', [
            'faqs' => $faqs
        ]);
    }
}
