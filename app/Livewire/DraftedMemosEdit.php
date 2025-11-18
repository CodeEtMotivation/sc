<?php

namespace App\Livewire;

use Livewire\Component;

class DraftedMemosEdit extends Component
{

    public  $object;
    public  $content;
    public  $author;
    public  $id;


    public function mount(String $object,String $content,String $author,int $id){
        $this->object = $object;
        $this->content = $content;
        $this->author = $author;
        $this->id = $id;
    }
    
    public function render()
    {
        return view('livewire.drafted-memos-edit');
    }
}
