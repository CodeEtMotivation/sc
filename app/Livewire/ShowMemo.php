<?php

namespace App\Livewire;

use Livewire\Component;
// use App\Models\Memo; // N'avez pas besoin d'importer le modèle Memo si pas de DB
use Livewire\Attributes\On;

class ShowMemo extends Component
{
    public $memo;
    public $showModal = false;

    // Cette fonction simule une base de données
    private function getMemosData()
    {
        return [
            (object)[
                'id' => 1,
                'from' => 'Jean Dupont',
                'author' => 'Alice Martin',
                'subject' => 'Rapport Mensuel Q3',
                'date' => '2024-07-26',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam scelerisque leo consequat, auctor elit ac, tristique felis. In hac habitasse platea dictumst.'
            ],
            (object)[
                'id' => 2,
                'from' => 'Service RH',
                'author' => 'Bob Lebrun',
                'subject' => 'Nouvelles directives de télétravail',
                'date' => '2024-07-25',
                'content' => 'Veuillez prendre connaissance des dernières mises à jour concernant la politique de télétravail. Disponible sur l\'intranet.'
            ],
            (object)[
                'id' => 3,
                'from' => 'Direction Générale',
                'author' => 'Carole Dubois',
                'subject' => 'Assemblée Générale Annuelle',
                'date' => '2024-07-24',
                'content' => 'L\'Assemblée Générale Annuelle se tiendra le 15 août. Tous les actionnaires sont invités à participer.'
            ],
            // Ajoutez d'autres mémos si nécessaire
        ];
    }

    #[On('show')]
    public function show($memoId)
    {
        // Récupérer tous les mémos simulés
        $allMemos = $this->getMemosData();

        // Trouver le mémo correspondant à l'ID
        $foundMemo = null;
        foreach ($allMemos as $m) {
            if ($m->id == $memoId) {
                $foundMemo = $m;
                break;
            }
        }

        $this->memo = $foundMemo;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->memo = null;
    }

    public function render()
    {
        return view('livewire.show-memo');
    }
}