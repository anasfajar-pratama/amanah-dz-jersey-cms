<?php

namespace App\Filament\Resources\CalculatorDiscountResource\Pages;

use App\Filament\Resources\CalculatorDiscountResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCalculatorDiscount extends EditRecord
{
    protected static string $resource = CalculatorDiscountResource::class;
    protected function getHeaderActions(): array { return [Actions\DeleteAction::make()]; }
}
