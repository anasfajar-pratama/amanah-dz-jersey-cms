<?php

namespace App\Filament\Resources\TrustPointResource\Pages;

use App\Filament\Resources\TrustPointResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTrustPoint extends EditRecord
{
    protected static string $resource = TrustPointResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
}
