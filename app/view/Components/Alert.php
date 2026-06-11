<?php
// File: app/View/Components/Alert.php

namespace App\View\Components;

use Illuminate\View\Component;

class Alert extends Component
{
    public function __construct(
        public string $type = 'info',
        public string $title = '',
        public bool $dismissible = true,
    ) {}

    public function render()
    {
        return view('components.alert');
    }
}
