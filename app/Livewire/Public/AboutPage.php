<?php

namespace App\Livewire\Public;

use App\Models\WebsiteSetting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Tentang KOLE — KOLE Coffee Roastery')]
class AboutPage extends Component
{
    public function render()
    {
        return view('livewire.public.about-page', [
            'settings' => WebsiteSetting::current(),
            'title' => 'Tentang KOLE — KOLE Coffee Roastery',
        ]);
    }
}