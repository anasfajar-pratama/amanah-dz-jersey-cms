<?php

namespace App\Filament\Resources\PortfolioResource\Pages;

use App\Filament\Resources\PortfolioResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache;

class EditPortfolio extends EditRecord
{
    protected static string $resource = PortfolioResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
    protected function afterSave(): void { Cache::forget('homepage_data'); }
}
