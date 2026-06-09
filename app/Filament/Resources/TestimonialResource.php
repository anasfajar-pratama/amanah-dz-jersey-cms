<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'Konten Halaman';
    protected static ?string $navigationLabel = 'Testimoni';
    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('customer_name')->label('Nama Pelanggan')->required(),
            Forms\Components\TextInput::make('customer_position')->label('Jabatan / Asal Kota'),
            Forms\Components\FileUpload::make('customer_photo')->label('Foto')->image()->directory('testimonials')->avatar(),
            Forms\Components\Select::make('rating')->label('Rating')
                ->options([1=>'1',2=>'2',3=>'3',4=>'4',5=>'5'])->default(5)->required(),
            Forms\Components\Textarea::make('review')->label('Ulasan')->required()->rows(4)->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('customer_photo')->label('Foto')->circular(),
            Tables\Columns\TextColumn::make('customer_name')->label('Nama')->searchable(),
            Tables\Columns\TextColumn::make('rating')->label('Rating'),
            Tables\Columns\TextColumn::make('review')->label('Ulasan')->limit(60),
            Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])
        ->filters([Tables\Filters\TrashedFilter::make()])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit'   => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
