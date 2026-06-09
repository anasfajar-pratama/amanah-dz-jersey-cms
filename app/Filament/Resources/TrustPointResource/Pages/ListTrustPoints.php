<?php

namespace App\Filament\Resources\TrustPointResource\Pages;

use App\Filament\Resources\TrustPointResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrustPoints extends ListRecords
{
    protected static string $resource = TrustPointResource::class;
    protected function getHeaderActions(): array { return [Actions\CreateAction::make()]; }
}
