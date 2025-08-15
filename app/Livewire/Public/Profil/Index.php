<?php

namespace App\Livewire\Public\Profil;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.public.profil.index')->layout('layout.app',[
            'title'=> 'Profile',
        ]);
    }
}
