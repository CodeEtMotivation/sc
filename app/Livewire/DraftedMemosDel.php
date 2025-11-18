<?php

namespace App\Livewire;

use Livewire\Component;

class DraftedMemosDel extends Component
{
    public  $id;

    public function mount(int $id){
        $this->id = $id;
    }

    public function render()
    {
        return view('livewire.drafted-memos-del');
    }
}
