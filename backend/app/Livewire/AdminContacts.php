<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Contact;

class AdminContacts extends Component
{
    public $selectedContact = null;
    public $showContactModal = false;
    public $adminNotes = '';
    public $filter = 'all'; // all, unread, read

    public function mount()
    {
        $this->loadSelectedContact();
    }

    public function selectContact($contactId)
    {
        $this->selectedContact = Contact::find($contactId);

        if ($this->selectedContact && !$this->selectedContact->read) {
            $this->selectedContact->markAsRead();
        }

        $this->adminNotes = $this->selectedContact->admin_notes ?? '';
        $this->showContactModal = true;
    }

    public function closeModal()
    {
        $this->showContactModal = false;
        $this->selectedContact = null;
        $this->adminNotes = '';
    }

    public function saveNotes()
    {
        if ($this->selectedContact) {
            $this->selectedContact->update([
                'admin_notes' => $this->adminNotes
            ]);

            session()->flash('message', 'Notes sauvegardées avec succès.');
        }
    }

    public function markAsRead($contactId)
    {
        $contact = Contact::find($contactId);
        if ($contact) {
            $contact->markAsRead();
            session()->flash('message', 'Message marqué comme lu.');
        }
    }

    public function markAsUnread($contactId)
    {
        $contact = Contact::find($contactId);
        if ($contact) {
            $contact->markAsUnread();
            session()->flash('message', 'Message marqué comme non lu.');
        }
    }

    public function deleteContact($contactId)
    {
        $contact = Contact::find($contactId);
        if ($contact) {
            $contact->delete();
            session()->flash('message', 'Message supprimé avec succès.');
            $this->closeModal();
        }
    }

    private function loadSelectedContact()
    {
        // Cette méthode peut être utilisée pour charger un contact spécifique depuis l'URL
    }

    public function render()
    {
        $query = Contact::query();

        switch ($this->filter) {
            case 'unread':
                $query->unread();
                break;
            case 'read':
                $query->read();
                break;
        }

        $contacts = $query->latest()->paginate(20);
        $stats = [
            'total' => Contact::count(),
            'unread' => Contact::unread()->count(),
            'read' => Contact::read()->count(),
        ];

        return view('livewire.admin-contacts', [
            'contacts' => $contacts,
            'stats' => $stats
        ]);
    }
}
