<?php

namespace App\Forms\Components;

use Closure;
use Filament\Forms\Components\Component;

class ChildCategoryList extends Component
{
    protected string $view = 'filament.forms.components.child-category-list';

    protected array | Closure | null  $items = [];



    public function __construct(
        protected string | \Closure $heading
    )
    {
    }
    public static function make(string | \Closure $heading): static
    {
        return app(static::class, ['heading' => $heading]);
    }

    public function items(array | Closure | null $items): static
    {

        $this->items = $items;

        return $this;
    }


    public function getItems(): array
    {
        return $this->evaluate($this->items);
    }

    public function getHeading(): string
    {
        return $this->evaluate($this->heading);
    }


}
