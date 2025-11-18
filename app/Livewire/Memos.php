<?php

namespace App\Livewire;

use Livewire\Component;

class Memos extends Component
{
    public string $activeTab = 'incoming'; // tabs par defaut selectionner
    public bool $showCreateFormModal = false; // Nouvelle propriété pour le modal

    public function selectTab(string $tab)
    {
        $this->activeTab = $tab;
    }

    // Méthodes pour ouvrir/fermer le modal
    public function openCreateForm()
    {
        $this->showCreateFormModal = true;
    }

    

    public function closeCreateForm()
    {
        $this->showCreateFormModal = false;
    }

    public function render()
    {
        return view('livewire.memos');
    }
}
