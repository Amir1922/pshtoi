<?php

namespace App\Livewire\Public\Galery;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.public.galery.index')->layout('layout.app', [
            'title' => 'Galery',
        ]);
    }
}
