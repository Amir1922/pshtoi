<?php

namespace App\Livewire\Public\Berita;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.public.berita.index')->layout('layout.app',[
            'title'=> 'Berita',
        ]);
    }
}
