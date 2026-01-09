<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Message;

class AdminContacts extends Component
{
    public $selectedMessage = null;
    public $showMessageModal = false;
    public $adminNotes = '';
    public $filter = 'all'; // all, unread, read
    public $selectedMessages = []; // Pour la sélection multiple
    public $selectAll = false; // Checkbox "tout sélectionner"

    public function mount()
    {
        $this->loadSelectedContact();
    }

    public function selectMessage($messageId)
    {
        $this->selectedMessage = Message::find($messageId);

        if ($this->selectedMessage && $this->selectedMessage->statut === 'non_lu') {
            $this->selectedMessage->update(['statut' => 'lu']);
        }

        $this->adminNotes = $this->selectedMessage->notes_admin ?? '';
        $this->showMessageModal = true;
    }

    public function closeModal()
    {
        $this->showMessageModal = false;
        $this->selectedMessage = null;
        $this->adminNotes = '';
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedMessages = $this->getFilteredMessages()->pluck('id')->toArray();
        } else {
            $this->selectedMessages = [];
        }
    }

    public function updatedSelectedMessages()
    {
        $totalFiltered = $this->getFilteredMessages()->count();
        $this->selectAll = count($this->selectedMessages) === $totalFiltered && $totalFiltered > 0;
    }

    public function markSelectedAsRead()
    {
        if (empty($this->selectedMessages)) {
            session()->flash('error', 'Aucun message sélectionné.');
            return;
        }

        Message::whereIn('id', $this->selectedMessages)->update(['statut' => 'lu']);
        $this->selectedMessages = [];
        $this->selectAll = false;
        session()->flash('message', count($this->selectedMessages) . ' message(s) marqué(s) comme lu(s).');
    }

    public function markSelectedAsUnread()
    {
        if (empty($this->selectedMessages)) {
            session()->flash('error', 'Aucun message sélectionné.');
            return;
        }

        Message::whereIn('id', $this->selectedMessages)->update(['statut' => 'non_lu']);
        $this->selectedMessages = [];
        $this->selectAll = false;
        session()->flash('message', count($this->selectedMessages) . ' message(s) marqué(s) comme non lu(s).');
    }

    public function deleteSelected()
    {
        if (empty($this->selectedMessages)) {
            session()->flash('error', 'Aucun message sélectionné.');
            return;
        }

        Message::whereIn('id', $this->selectedMessages)->delete();
        $this->selectedMessages = [];
        $this->selectAll = false;
        session()->flash('message', count($this->selectedMessages) . ' message(s) supprimé(s) avec succès.');
    }

    private function getFilteredMessages()
    {
        $query = Message::query();

        switch ($this->filter) {
            case 'unread':
                $query->where('statut', 'non_lu');
                break;
            case 'read':
                $query->where('statut', 'lu');
                break;
        }

        return $query->get();
    }

    public function saveNotes()
    {
        if ($this->selectedMessage) {
            $this->selectedMessage->update([
                'notes_admin' => $this->adminNotes
            ]);

            session()->flash('message', 'Notes sauvegardées avec succès.');
        }
    }

    public function markAsRead($messageId)
    {
        $message = Message::find($messageId);
        if ($message) {
            $message->update(['statut' => 'lu']);
            session()->flash('message', 'Message marqué comme lu.');
        }
    }

    public function markAsUnread($messageId)
    {
        $message = Message::find($messageId);
        if ($message) {
            $message->update(['statut' => 'non_lu']);
            session()->flash('message', 'Message marqué comme non lu.');
        }
    }

    public function deleteMessage($messageId)
    {
        $message = Message::find($messageId);
        if ($message) {
            $message->delete();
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
        $query = Message::query();

        switch ($this->filter) {
            case 'unread':
                $query->where('statut', 'non_lu');
                break;
            case 'read':
                $query->where('statut', 'lu');
                break;
        }

        $messages = $query->latest()->paginate(20);
        $stats = [
            'total' => Message::count(),
            'unread' => Message::where('statut', 'non_lu')->count(),
            'read' => Message::where('statut', 'lu')->count(),
        ];

        return view('livewire.admin-contacts', [
            'contacts' => $messages, // Garder le nom 'contacts' pour la vue
            'stats' => $stats
        ]);
    }
}
