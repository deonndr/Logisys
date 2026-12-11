<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class DashboardLayout extends Component
{
    public function __construct(public array $navigation = []) {}

    public function render(): View
    {
        return view('layouts.dashboard');
    }
}
