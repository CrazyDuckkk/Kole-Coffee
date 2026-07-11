<?php
namespace App\Livewire\SuperAdmin\Report;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class AdvancedReport extends Component
{
    public function render()
    {
        return view('livewire.super-admin.report.advanced-report');
    }
}