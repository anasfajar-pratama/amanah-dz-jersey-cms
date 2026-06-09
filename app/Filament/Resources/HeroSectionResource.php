<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSectionResource\Pages;
use App\Models\HeroSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Cache;

class HeroSectionResource extends Resource
{
    protected static ?string $model = HeroSection::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Konten Halaman';
    protected static ?string $navigationLabel = 'Hero Section';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('eyebrow_text')->label('Eyebrow Text (kecil di atas judul)'),
            Forms\Components\TextInput::make('title')->label('Judul Utama')->required(),
            Forms\Components\Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
            Forms\Components\TextInput::make('primary_button_text')->label('Teks Tombol Utama'),
            Forms\Components\TextInput::make('primary_button_link')->label('Link Tombol Utama'),
            Forms\Components\TextInput::make('secondary_button_text')->label('Teks Tombol Sekunder'),
            Forms\Components\TextInput::make('secondary_button_link')->label('Link Tombol Sekunder'),
            Forms\Components\FileUpload::make('background_image')->label('Background Image')->image()->directory('hero')->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->label('Judul'),
            Tables\Columns\TextColumn::make('eyebrow_text')->label('Eyebrow'),
        ])->actions([Tables\Actions\EditAction::make()->after(fn () => Cache::forget('homepage_data'))]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageHeroSections::route('/')];
    }
}
