<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Component;

class FooterVerticalCard extends Component
{
    protected string $view = 'filament.forms.components.footer-vertical-card';

    protected array|\Closure|null $items = [];

    public static function make(): static
    {
        return new static();
    }

    public function items(array|\Closure|null $items): static
    {

        $this->items = $items;

        return $this;

    }

    public function getItems()
    {
        return $this->evaluate($this->items);
    }
}
