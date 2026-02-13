<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Enums\ProductVariationTypeEnum;
use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class ProductVariationTypes extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Variation Types';

    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Repeater::make('variation_types')->label(false)->relationship()->collapsible()->defaultItems(1)->addActionLabel('Add new variation type')->columns(2)->columnSpan(2)
                    ->schema([
                        TextInput::make('name')->required(),
                        Select::make('type')->options(ProductVariationTypeEnum::labels())->required(),
                        Section::make()->schema([
                            Repeater::make('options')->relationship()->collapsible()
                                ->schema([
                                    TextInput::make('name')->columnSpan(2)->required(),
                                    FileUpload::make('images')->directory('form-attachments')->multiple()->maxFiles(6)->panelLayout('grid')->reorderable()->appendFiles()->preserveFilenames()->image()->imageEditor()->columnSpan(2)
                                ])
                                ->columnSpan(2),
                        ]),
                    ])
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
