<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CalculatorPriceResource\Pages;
use App\Models\CalculatorPrice;
use App\Models\Material;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CalculatorPriceResource extends Resource
{
    protected static ?string $model = CalculatorPrice::class;
    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $navigationGroup = 'Kalkulator Harga';
    protected static ?string $navigationLabel = 'Harga Dasar';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('service_id')->label('Layanan')
                ->options(Service::active()->pluck('name', 'id'))->searchable()->required(),
            Forms\Components\Select::make('material_id')->label('Bahan')
                ->options(Material::active()->pluck('name', 'id'))->searchable()->required(),
            Forms\Components\TextInput::make('base_price')->label('Harga Dasar (Rp/pcs)')->numeric()->prefix('Rp')->required(),
            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('service.name')->label('Layanan')->searchable(),
            Tables\Columns\TextColumn::make('material.name')->label('Bahan')->searchable(),
            Tables\Columns\TextColumn::make('base_price')->label('Harga Dasar')->money('IDR', locale: 'id'),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCalculatorPrices::route('/'),
            'create' => Pages\CreateCalculatorPrice::route('/create'),
            'edit'   => Pages\EditCalculatorPrice::route('/{record}/edit'),
        ];
    }
}
