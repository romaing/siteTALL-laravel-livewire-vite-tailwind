<?php

namespace App\Livewire;

use App\Models\Message;
use Livewire\Component;

class ContactForm extends Component
{
    public $nom = '';
    public $email = '';
    public $telephone = '';
    public $sujet = '';
    public $message = '';
    public $accept_conditions = false;

    protected $rules = [
        'nom' => 'required|string|min:2|max:255',
        'email' => 'required|email|max:255',
        'telephone' => 'nullable|string|regex:/^[0-9+\-\s()]+$/|max:20',
        'sujet' => 'required|string|min:5|max:255',
        'message' => 'required|string|min:10|max:2000',
        'accept_conditions' => 'accepted',
    ];

    protected $messages = [
        'nom.required' => 'Le nom est obligatoire.',
        'nom.min' => 'Le nom doit contenir au moins 2 caractères.',
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'L\'email n\'est pas valide.',
        'telephone.regex' => 'Le numéro de téléphone n\'est pas valide.',
        'sujet.required' => 'Le sujet est obligatoire.',
        'sujet.min' => 'Le sujet doit contenir au moins 5 caractères.',
        'message.required' => 'Le message est obligatoire.',
        'message.min' => 'Le message doit contenir au moins 10 caractères.',
        'accept_conditions.accepted' => 'Vous devez accepter les conditions générales.',
    ];

    /**
     * Validate a specific property when updated.
     */
    public function updated(string $propertyName): void
    {
        $this->validateOnly($propertyName);
    }

    /**
     * Submit the contact form.
     */
    public function submit(): void
    {
        // Validation complète
        $validatedData = $this->validate();

        // Créer le message en base
        $message = new Message();
        $message->fill([
            'nom' => $validatedData['nom'],
            'email' => $validatedData['email'],
            'telephone' => $validatedData['telephone'],
            'sujet' => $validatedData['sujet'],
            'message' => $validatedData['message'],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'statut' => 'non_lu',
        ]);
        $message->save();

        // Réinitialiser manuellement chaque champ
        $this->nom = '';
        $this->email = '';
        $this->telephone = '';
        $this->sujet = '';
        $this->message = '';
        $this->accept_conditions = false;

        // Message de remerciement personnalisé
        session()->flash('message', 'Merci ' . $validatedData['nom'] . ' ! Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais, généralement sous 24-48 heures.');
    }

    /**
     * Render the contact form component.
     */
    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.contact-form');
    }
}
