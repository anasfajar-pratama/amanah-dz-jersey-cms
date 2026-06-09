<?php

namespace App\Filament\Resources\CalculatorDiscountResource\Pages;

use App\Filament\Resources\CalculatorDiscountResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCalculatorDiscounts extends ListRecords
{
    protected static string $resource = CalculatorDiscountResource::class;
    protected function getHeaderActions(): array { return [Actions\CreateAction::make()]; }
}
