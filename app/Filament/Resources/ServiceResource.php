<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Konten Halaman';
    protected static ?string $navigationLabel = 'Layanan';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Layanan')->schema([
                Forms\Components\TextInput::make('name')->label('Nama Layanan')->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')->label('Slug')->required(),
                Forms\Components\Select::make('category')->label('Kategori')
                    ->options(['jersey' => 'Jersey', 'textile' => 'Textile Printing', 'hijab' => 'Hijab Printing'])
                    ->required(),
                Forms\Components\TextInput::make('tag')->label('Tag (contoh: POPULAR)'),
                Forms\Components\FileUpload::make('image')->label('Gambar')->image()->directory('services'),
                Forms\Components\Textarea::make('short_description')->label('Deskripsi Singkat')->rows(3),
                Forms\Components\RichEditor::make('long_description')->label('Deskripsi Lengkap')->columnSpanFull(),
                Forms\Components\Toggle::make('is_featured')->label('Featured'),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
            ])->columns(2),
            Forms\Components\Section::make('Fitur Layanan')->schema([
                Forms\Components\Repeater::make('features')
                    ->relationship()
                    ->schema([
                        Forms\Components\TextInput::make('feature_text')->label('Fitur')->required(),
                        Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->addActionLabel('Tambah Fitur'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')->label('Gambar'),
            Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
            Tables\Columns\TextColumn::make('category')->label('Kategori'),
            Tables\Columns\IconColumn::make('is_featured')->label('Featured')->boolean(),
            Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            Tables\Columns\TextColumn::make('sort_order')->label('Urutan')->sortable(),
        ])
        ->filters([Tables\Filters\TrashedFilter::make()])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
            Tables\Actions\RestoreAction::make(),
        ])
        ->reorderable('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit'   => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
