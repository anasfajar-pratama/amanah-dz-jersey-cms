<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Layanan', Service::count())
                ->description('Layanan aktif: ' . Service::where('is_active', true)->count())
                ->color('primary')
                ->icon('heroicon-o-briefcase'),
            Stat::make('Total Portofolio', Portfolio::count())
                ->description('Portofolio aktif: ' . Portfolio::where('is_active', true)->count())
                ->color('success')
                ->icon('heroicon-o-photo'),
            Stat::make('Total Testimoni', Testimonial::count())
                ->description('Testimoni aktif: ' . Testimonial::where('is_active', true)->count())
                ->color('warning')
                ->icon('heroicon-o-chat-bubble-left-right'),
            Stat::make('Total Kontak Sales', Contact::count())
                ->description('Kontak aktif: ' . Contact::where('is_active', true)->count())
                ->color('danger')
                ->icon('heroicon-o-phone'),
        ];
    }
}
