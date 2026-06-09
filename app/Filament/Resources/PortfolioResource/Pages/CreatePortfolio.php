<?php

namespace App\Filament\Resources\PortfolioResource\Pages;

use App\Filament\Resources\PortfolioResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Cache;

class CreatePortfolio extends CreateRecord
{
    protected static string $resource = PortfolioResource::class;
    protected function afterCreate(): void { Cache::forget('homepage_data'); }
}
