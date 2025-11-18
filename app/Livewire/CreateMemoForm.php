<?php

namespace App\Livewire;

use Livewire\Component;

class CreateMemoForm extends Component
{

    public string $objet = '';
    public string $contenu = '';
    public string $emetteur = '';
    public string $service = '';
    public string $auteur = '';
    public ?string $date = null;

    protected $rules = [
        'objet' => 'required|string|max:255',
        'contenu' => 'required|string',
        'emetteur' => 'required|string',
        'service' => 'required|string',
        'auteur' => 'required|string',
        'date' => 'nullable|date',
        // 'attachments.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048', // Règle d'exemple pour les fichiers
    ];

    public function submitForm()
    {
        $this->validate();

        // Logique pour sauvegarder le mémo
        // Ex: Memo::create([...])

        // Après la sauvegarde, fermez le modal
        $this->dispatch('close-modal');

        // Vous pouvez également émettre un événement pour rafraîchir la liste des mémos
        // $this->dispatch('memoCreated');
    }
    

    public function close()
    {
        $this->dispatch('close-modal');
    }


    public function render()
    {
        return view('livewire.create-memo-form');
    }
}
