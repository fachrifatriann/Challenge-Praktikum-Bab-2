<?php
// File: app/View/Components/Badge.php

namespace App\View\Components;

use Illuminate\View\Component;

class Badge extends Component
{
    public function __construct(
        public string $color = 'primary',
        public bool $pill = false,
        public bool $outline = false,
    ) {}

    public function render()
    {
        return view('components.badge');
    }
}
