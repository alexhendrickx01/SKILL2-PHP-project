<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TTCWestelLayout extends Component
{
    public int $showName;

    public function __construct(int $showName = 0)
    {
        $this->showName = $showName;
    }
    /**
     * Create a new component instance.
     */


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('layouts.ttc-westel-layout');
    }
}
