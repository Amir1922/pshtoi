<?php

namespace App\Livewire\Public\Detailberita;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.public.detailberita.index')->layout('layout.app', [
            'title' => 'Detail Berita',
        ]);
    }
}
