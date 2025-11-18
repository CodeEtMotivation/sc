<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class ReplyMemo extends Component
{
    public $memo;
    public $showReplyModal = false;
    public $replyContent = '';

    private function getMemosData()
    {
        return [
            // ... Votre tableau de données de mémos simulées ...
            (object)[
                'id' => 1,
                'from' => 'Jean Dupont',
                'author' => 'Alice Martin',
                'subject' => 'Rapport Mensuel Q3',
                'date' => '2024-07-26',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam scelerisque leo consequat, auctor elit ac, tristique felis. In hac habitasse platea dictumst.',
                'priere_faire_necessaire' => true,
                'reference' => 'REF-001',
                'emetteur' => 'Service Comptabilité',
                'service' => 'Finance',
                'objet' => 'Rapport des ventes du troisième trimestre',
                'concerne' => 'Analyse des performances',
                'sender_name' => 'Jean Dupont',
                'sender_title' => 'Directeur Financier',
                'recipient_name' => 'Équipe de Direction',
                'recipient_title' => 'Direction Générale',
                'document_id' => 'DOC-456'
            ],
            (object)[
                'id' => 2,
                'from' => 'Service RH',
                'author' => 'Bob Lebrun',
                'subject' => 'Nouvelles directives de télétravail',
                'date' => '2024-07-25',
                'content' => 'Veuillez prendre connaissance des dernières mises à jour concernant la politique de télétravail. Disponible sur l\'intranet.',
                'priere_prendre_connaissance' => true,
                'reference' => 'RH-005',
                'emetteur' => 'Service des Ressources Humaines',
                'service' => 'RH',
                'objet' => 'Mise à jour des règles de télétravail',
                'concerne' => 'Applicable à tous les employés',
                'sender_name' => 'Bob Lebrun',
                'sender_title' => 'Responsable RH',
                'recipient_name' => 'Tous les employés',
                'recipient_title' => 'Personnel',
                'document_id' => 'DOC-789'
            ],
            (object)[
                'id' => 3,
                'from' => 'Direction Générale',
                'author' => 'Carole Dubois',
                'subject' => 'Assemblée Générale Annuelle',
                'date' => '2024-07-24',
                'content' => 'L\'Assemblée Générale Annuelle se tiendra le 15 août. Tous les actionnaires sont invités à participer.',
                'priere_decider' => true,
                'reference' => 'DG-010',
                'emetteur' => 'Secrétariat Général',
                'service' => 'Direction',
                'objet' => 'Convocation à l\'Assemblée Générale',
                'concerne' => 'Information des actionnaires',
                'sender_name' => 'Carole Dubois',
                'sender_title' => 'Directrice Générale',
                'recipient_name' => 'Actionnaires',
                'recipient_title' => 'Gouvernance',
                'document_id' => 'DOC-101'
            ],
        ];
    }

    #[On('replyMemo')]
    public function showReplyModal($memoId)
    {
        $allMemos = $this->getMemosData();
        $foundMemo = null;
        foreach ($allMemos as $m) {
            if ($m->id == $memoId) {
                $foundMemo = $m;
                break;
            }
        }
        $this->memo = $foundMemo;
        $this->showReplyModal = true;
        $this->replyContent = ''; // Réinitialiser le contenu de la réponse
    }

    public function sendReply()
    {
        // Logique pour envoyer la réponse (sauvegarder en DB, envoyer email, etc.)
        // Utilisez $this->memo->id et $this->replyContent
        session()->flash('success', 'Réponse envoyée pour le mémo ' . $this->memo->subject);
        $this->closeReplyModal();
    }

    public function closeReplyModal()
    {
        $this->showReplyModal = false;
        $this->memo = null;
        $this->replyContent = '';
    }

    public function render()
    {
        return view('livewire.replymemo');
    }
}