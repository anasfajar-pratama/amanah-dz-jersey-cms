<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages;
use App\Models\Portfolio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Konten Halaman';
    protected static ?string $navigationLabel = 'Portofolio';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')->label('Judul')->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
            Forms\Components\TextInput::make('slug')->label('Slug')->required(),
            Forms\Components\Select::make('category')->label('Kategori')
                ->options(['jersey' => 'Jersey', 'textile' => 'Textile Printing', 'hijab' => 'Hijab Printing']),
            Forms\Components\FileUpload::make('image')->label('Gambar Utama')->image()->directory('portfolio'),
            Forms\Components\FileUpload::make('gallery_images')->label('Galeri Gambar')->image()->directory('portfolio/gallery')->multiple()->reorderable(),
            Forms\Components\Textarea::make('description')->label('Deskripsi')->rows(4)->columnSpanFull(),
            Forms\Components\Toggle::make('is_featured')->label('Featured'),
            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
            Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('Gambar'),
            Tables\Columns\TextColumn::make('title')->label('Judul')->searchable(),
            Tables\Columns\TextColumn::make('category')->label('Kategori'),
            Tables\Columns\IconColumn::make('is_featured')->label('Featured')->boolean(),
            Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])
        ->filters([Tables\Filters\TrashedFilter::make()])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->reorderable('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit'   => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}
