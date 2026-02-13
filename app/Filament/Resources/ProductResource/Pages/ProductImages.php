<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class ProductImages extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Images';

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('images')->directory('form-attachments')->multiple()->maxFiles(1)->reorderable()->preserveFilenames()->image()->appendFiles()->label(false)->imageEditor()->columnSpan(2)
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
