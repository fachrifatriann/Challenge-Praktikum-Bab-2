<?php
// File: app/View/Components/Card.php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public function __construct(
        public string $title = '',
        public bool $shadow = false,
        public bool $border = true,
    ) {}

    public function render()
    {
        return view('components.card');
    }
}
