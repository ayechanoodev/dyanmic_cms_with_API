<?php

namespace App\Filament\Resources\ProductPageResource\Pages;

use App\Filament\Resources\ProductPageResource;
use App\Forms\Components\ChildCategoryList;
use App\Models\MainCategory;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Pages\Page;

class ProductPageCreate extends Page implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    protected static string $resource = ProductPageResource::class;

    protected static string $view = 'filament.resources.product-page-resource.pages.product-page-create';

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('search')
                    ->options(MainCategory::get()->pluck('name', 'id'))
                    ->live(),
                ChildCategoryList::make('')
                    ->label('Child Category  List')
                    ->items(function (Get $get) {
                        $parent_id = $get('search');

                        if (is_null($parent_id)) {
                            return [];
                        }

                        $data = MainCategory::where('parent_id', $parent_id)
                            ->get()->pluck('name', 'id')->toArray();

                        return $data;
                    }),
            ])
            ->statePath('data');
    }

    public function create(): void
    {
        dd($this->data);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('Save')
                ->color('primary')
                ->submit('Submit'),
        ];
    }
}
