<?php

namespace App\Livewire;
use App\Models\User;

use Livewire\Component;

class Sidebar extends Component
{
    public User $user; // Déclare une propriété publique de type User
    public $activeTab = 'dashboard'; // Pour garder une trace de l'onglet actif

    // Méthode de montage du composant
    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function selectTab($tab)
    {
        $this->activeTab = $tab;

        // Nouvelle façon d'émettre un événement dans Livewire 3
        $this->dispatch('tabSelected', tab: $tab); // Notez le 'tab:' pour les arguments nommés
    }

    public function render()
    {
        return view('livewire.sidebar');
    }
}