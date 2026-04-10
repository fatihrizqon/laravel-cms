<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PublicLayout extends Component
{
    public function __construct(
        public array $seoMeta = [],
        public ?array $schema = null,
    ) {}

    public function render()
    {
        return view('layouts.public');
    }
}
