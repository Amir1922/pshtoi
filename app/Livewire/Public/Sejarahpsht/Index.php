<?php

namespace App\Livewire\Public\SejarahPSHT;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.public.sejarahpsht.index')->layout('layout.app',[
            'title'=> 'Sejarahpsht',
        ]);
    }
}
