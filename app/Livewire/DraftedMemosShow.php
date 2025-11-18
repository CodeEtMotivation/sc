<?php

namespace App\Livewire;

use App\Models\Entity;
use Livewire\Component;

class DraftedMemosShow extends Component
{
    public  $object;
    public  $content;
    public  $date;
    public  $author;
    public  $entity;
    public  $entityName;


    public function mount(String $object,String $content,String $date,String $author,String $entity){
        $this->object = $object;
        $this->content = $content;
        $this->date = $date;
        $this->author = $author;
        $this->entity = $entity;
        $this->entityName = $this->readEntity($this->entity);
        
    }

    public function readEntity(int $id)
        {
            $entity = Entity::find($id); // Tente de trouver l'entité

            if ($entity) {
                return $entity->entitled; // Retourne l'attribut si l'entité existe
            }

            return null; // Ou lancez une exception, ou retournez une valeur par défaut, si l'entité n'est pas trouvée
        }

    public function render()
    {
        return view('livewire.drafted-memos-show');
    }
}
