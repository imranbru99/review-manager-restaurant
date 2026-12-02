<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReviewManagerRestaurantRecord;
use App\Models\ReviewManagerRestaurantParty;
use App\Models\ReviewManagerRestaurantCash;
use App\Models\ReviewManagerRestaurantCrew;
use App\Models\ReviewManagerRestaurantSupply;
use App\Models\ReviewManagerRestaurantDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Review Manager Restaurant', (string) ReviewManagerRestaurantRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Review Manager Restaurant', (string) ReviewManagerRestaurantParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverdesk', (string) ReviewManagerRestaurantCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) ReviewManagerRestaurantCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Review Manager Restaurant', (string) ReviewManagerRestaurantSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverdesk', (string) ReviewManagerRestaurantDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}
