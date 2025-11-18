<?php

namespace App\Livewire;

use Livewire\Component;

class SentMemos extends Component
{
    public  $memos;
    public function mount()
    {
        // Exemple de données. En production, vous feriez une requête à la base de données.
        $this->memos = "send Memo";
    }

    // Ajoutez ici des méthodes pour la gestion des mémos entrants (ex: delete, markAsRead)
    
    public function render()
    {
        return view('livewire.sent-memos');
    }
}
