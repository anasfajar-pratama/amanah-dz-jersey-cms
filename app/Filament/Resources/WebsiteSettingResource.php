<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WebsiteSettingResource\Pages;
use App\Models\WebsiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WebsiteSettingResource extends Resource
{
    protected static ?string $model = WebsiteSetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Pengaturan Website';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make()->tabs([
                Forms\Components\Tabs\Tab::make('Umum')->schema([
                    Forms\Components\TextInput::make('site_name')->label('Nama Website')->required(),
                    Forms\Components\TextInput::make('tagline')->label('Tagline'),
                    Forms\Components\FileUpload::make('logo')->label('Logo')->image()->directory('settings')->columnSpanFull(),
                    Forms\Components\FileUpload::make('favicon')->label('Favicon')->image()->directory('settings'),
                    Forms\Components\TextInput::make('copyright_text')->label('Teks Copyright'),
                ]),
                Forms\Components\Tabs\Tab::make('SEO')->schema([
                    Forms\Components\TextInput::make('meta_title')->label('Meta Title'),
                    Forms\Components\Textarea::make('meta_description')->label('Meta Description')->rows(3),
                ]),
                Forms\Components\Tabs\Tab::make('Kontak')->schema([
                    Forms\Components\TextInput::make('whatsapp_primary')->label('WhatsApp Utama'),
                    Forms\Components\TextInput::make('email')->label('Email')->email(),
                    Forms\Components\Textarea::make('address')->label('Alamat')->rows(3),
                ]),
                Forms\Components\Tabs\Tab::make('Sosial Media')->schema([
                    Forms\Components\TextInput::make('instagram_url')->label('Instagram URL')->url(),
                    Forms\Components\TextInput::make('facebook_url')->label('Facebook URL')->url(),
                    Forms\Components\TextInput::make('tiktok_url')->label('TikTok URL')->url(),
                    Forms\Components\TextInput::make('youtube_url')->label('YouTube URL')->url(),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('site_name')->label('Nama Website'),
            Tables\Columns\TextColumn::make('email')->label('Email'),
            Tables\Columns\TextColumn::make('whatsapp_primary')->label('WhatsApp'),
        ])->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageWebsiteSettings::route('/'),
        ];
    }
}
