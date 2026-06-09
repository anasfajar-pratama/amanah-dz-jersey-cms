<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;
    protected static ?string $navigationIcon = 'heroicon-o-phone';
    protected static ?string $navigationGroup = 'Konten Halaman';
    protected static ?string $navigationLabel = 'Kontak Sales';
    protected static ?int $navigationSort = 9;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('division')->label('Divisi')->required()
                ->placeholder('contoh: Sales Jersey'),
            Forms\Components\TextInput::make('contact_name')->label('Nama PIC')->required(),
            Forms\Components\TextInput::make('whatsapp_number')->label('No. WhatsApp')->required()
                ->placeholder('628xxxx'),
            Forms\Components\TextInput::make('email')->label('Email')->email(),
            Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('division')->label('Divisi')->searchable(),
            Tables\Columns\TextColumn::make('contact_name')->label('Nama'),
            Tables\Columns\TextColumn::make('whatsapp_number')->label('WhatsApp'),
            Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])
        ->filters([Tables\Filters\TrashedFilter::make()])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListContacts::route('/'),
            'create' => Pages\CreateContact::route('/create'),
            'edit'   => Pages\EditContact::route('/{record}/edit'),
        ];
    }
}
