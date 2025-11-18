<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Memos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection; // Ajoutez ceci pour être explicite

class DraftedMemos extends Component
{
    public  $memos;
    public Collection $userMemos; // Type hint comme Collection pour plus de robustesse
    public bool $showDraftedMemoModal = false; // Nouvelle propriété pour le modal
    public bool $editDraftedMemoModal = false; // Nouvelle propriété pour le modal
    public bool $delDraftedMemoModal = false; // Nouvelle propriété pour le modal


    public function mount()
    {
        // Exemple de données. En production, vous feriez une requête à la base de données.
        $this->memos = "draft Memo";
        // Appelez la méthode de récupération des mémos lors de l'initialisation du composant
        $this->loadUserMemos();
    }

    // Méthodes pour ouvrir/fermer le modal
    public function openDraftedShow()
    {
        $this->showDraftedMemoModal = true;
    }

    // Méthodes pour ouvrir/fermer le modal
    public function openDraftedEdit()
    {
        $this->editDraftedMemoModal = true;
    }

    // Méthodes pour ouvrir/fermer le modal
    public function openDraftedDel()
    {
        $this->delDraftedMemoModal = true;
    }

    public function closeDraftedShow()
    {
        $this->showDraftedMemoModal = false;
    }

    public function closeDraftedEdit()
    {
        $this->editDraftedMemoModal = false;
    }

    public function closeDraftedDel()
    {
        $this->delDraftedMemoModal = false;
    }

     // Nouvelle méthode pour charger les mémos de l'utilisateur authentifié
     public function loadUserMemos()
     {
         // Vérifiez si un utilisateur est authentifié
         if (Auth::check()) {
             $authId = Auth::id(); // Récupère l'ID de l'utilisateur authentifié
 
             // Récupère tous les mémos où 'user_id' correspond à l'ID de l'utilisateur authentifié
             // Assurez-vous que votre modèle Memo a bien une colonne 'user_id'
             $this->userMemos = Memos::where('user_id', $authId)->get();
            
 
             
         } else {
             // Gérer le cas où l'utilisateur n'est pas authentifié
             $this->userMemos = collect(); // Retourne une collection vide
             // Ou vous pouvez rediriger, afficher un message d'erreur, etc.
         }
     }

    // Ajoutez ici des méthodes pour la gestion des mémos entrants (ex: delete, markAsRead)

    public function render()
    {
        return view('livewire.drafted-memos', [
            'allMemosAuth' => $this->userMemos,
        ]);
    }
}
