<?php

namespace App\Livewire\Public;

use App\Models\WebsiteSetting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Kontak — KOLE Coffee Roastery')]
class ContactPage extends Component
{
    public function render()
    {
        return view('livewire.public.contact-page', [
            'settings' => WebsiteSetting::current(),
            'title' => 'Kontak — KOLE Coffee Roastery',
        ]);
    }
}