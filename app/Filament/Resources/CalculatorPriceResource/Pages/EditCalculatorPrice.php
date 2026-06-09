<?php

namespace App\Filament\Resources\CalculatorPriceResource\Pages;

use App\Filament\Resources\CalculatorPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCalculatorPrice extends EditRecord
{
    protected static string $resource = CalculatorPriceResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
}
