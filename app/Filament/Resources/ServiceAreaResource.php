<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceAreaResource\Pages;
use App\Models\ServiceArea;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceAreaResource extends Resource
{
    protected static ?string $model = ServiceArea::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationGroup = 'Konten Halaman';
    protected static ?string $navigationLabel = 'Area Layanan';
    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Nama Kota/Area')->required(),
            Forms\Components\Select::make('category')->label('Wilayah')
                ->options(['jabodetabek' => 'Jabodetabek', 'jawa_barat' => 'Jawa Barat', 'jawa_tengah' => 'Jawa Tengah', 'jawa_timur' => 'Jawa Timur', 'luar_jawa' => 'Luar Jawa']),
            Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Kota/Area')->searchable(),
            Tables\Columns\TextColumn::make('category')->label('Wilayah'),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])->reorderable('sort_order')
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListServiceAreas::route('/'),
            'create' => Pages\CreateServiceArea::route('/create'),
            'edit'   => Pages\EditServiceArea::route('/{record}/edit'),
        ];
    }
}
