<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    public bool $wide;

    /**
     * Create a new component instance.
     */
    public function __construct(bool $wide = false)
    {
        $this->wide = $wide;
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
