<?php

namespace App\Livewire\Videos;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    protected $listeners = [
        'saved' => '$refresh',
    ];

    public function render()
    {
        return view('livewire.videos.index', [
            'videos' => Auth::user()->videos
        ]);
    }
}
