<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\ProductVariation;
use Filament\Actions;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class ProductVariations extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Variations';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-group';

    public function form(Form $form): Form
    {
        $types = $this->record->variation_types;
        $fields = [];

        foreach ($types as $type) {
            $fields[] = Hidden::make('variation_type_' . ($type->id) . '.id');
            $fields[] = TextInput::make('variation_type_' . ($type->id) . '.name')->label($type->name);
        }

        return $form
            ->schema([
                Repeater::make('variations')->label(false)->collapsible()->addable(false)->defaultItems(1)
                    ->schema([
                        Section::make()->schema($fields)->columns(2),
                        TextInput::make('quantity')->label('Quantity')->numeric(),
                        TextInput::make('price')->label('Price')->numeric()
                    ])
                    ->columns(2)->columnSpan(2),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $variations = $this->record->variations->toArray();

        $data['variations'] = $this->mergeCartesianWithExisting($this->record->variation_types, $variations);

        return $data;
    }

    private function mergeCartesianWithExisting($variation_types, $existing_data): array
    {
        $default_quantity = $this->record->quantity;
        $default_price = $this->record->price;

        $cartesian_product = $this->cartesianProduct($variation_types, $default_quantity, $default_price);
        $merged_result = [];

        foreach ($cartesian_product as $product) {
            $option_ids = collect($product)
                ->filter(fn($value, $key) => str_starts_with($key, 'variation_type_'))
                ->map(fn($option) => $option['id'])->values()->toArray();

            $match = array_filter($existing_data, function ($existing_option) use ($option_ids) {
                return $existing_option['variation_type_option_ids'] === $option_ids;
            });

            if (!empty($match)) {
                $existing_entry = reset($match);
                $product['id'] = $existing_entry['id'];
                $product['quantity'] = $existing_entry['quantity'];
                $product['price'] = $existing_entry['price'];
            } else {
                $product['quantity'] = $default_quantity;
                $product['price'] = $default_price;
            }

            $merged_result[] = $product;
        }

        return $merged_result;
    }

    private function cartesianProduct($variation_types, $default_quantity = null, $default_price = null): array
    {
        $result = [[]];

        foreach ($variation_types as $index => $variation_type) {
            $temp = [];

            foreach ($variation_type->options as $option) {
                foreach ($result as $combination) {
                    $new_combination = $combination + [
                        'variation_type_' . ($variation_type->id) => [
                            'id' => $option->id,
                            'name' => $option->name,
                            'label' => $variation_type->name,
                        ],
                    ];

                    $temp[] = $new_combination;
                }
            }

            $result = $temp;
        }

        foreach ($result as &$combination) {

            if (count($combination) === count($variation_types)) {
                $combination['quantity'] = $default_quantity;
                $combination['price'] = $default_price;
            }
        }

        return $result;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $formatted_data = [];

        foreach ($data['variations'] as $option) {
            $variation_type_option_ids = [];

            foreach ($this->record->variation_types as $variation_type) {
                $variation_type_option_ids[] = $option['variation_type_' . ($variation_type->id)]['id'];
            }

            $quantity = $option['quantity'];
            $price = $option['price'];

            if (ProductVariation::where('product_id', $this->record->id)->get()->isEmpty()) {
                $formatted_data[] = [
                    'variation_type_option_ids' => $variation_type_option_ids,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            } else {
                $formatted_data[] = [
                    'id' => $option['id'],
                    'variation_type_option_ids' => $variation_type_option_ids,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }
        }

        $data['variations'] = $formatted_data;

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $variations = $data['variations'];

        if (ProductVariation::where('product_id', $this->record->id)->get()->isEmpty()) {
            $record->variations()->createMany($variations);
        } else {
            $variations = collect($variations)->map(function ($variation) {
                return [
                    'id' => $variation['id'],
                    'variation_type_option_ids' => json_encode($variation['variation_type_option_ids']),
                    'quantity' => $variation['quantity'],
                    'price' => $variation['price'],
                ];
            })->toArray();

            $record->variations()->upsert($variations, ['id'], ['variation_type_option_ids', 'quantity', 'price']);
        }

        return $record;
    }
}
