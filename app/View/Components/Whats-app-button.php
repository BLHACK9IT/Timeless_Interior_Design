<?php

namespace App\View\Components;

use app;
use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class  Whats_app_button extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.whats-app-button');
    }
}
