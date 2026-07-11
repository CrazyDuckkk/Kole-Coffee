<?php

namespace App\Livewire\SuperAdmin\AuditTrail;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class AuditIndex extends Component
{
    use WithPagination;

    #[Url]
    public $user = '';

    #[Url]
    public $action = '';

    #[Url]
    public $startDate = '';

    #[Url]
    public $endDate = '';

    public function render()
    {
        return view('livewire.super-admin.audit-trail.audit-index');
    }
}
