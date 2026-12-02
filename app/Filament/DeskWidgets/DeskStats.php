<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailSalesTrackerRecord;
use App\Models\RetailSalesTrackerParty;
use App\Models\RetailSalesTrackerCash;
use App\Models\RetailSalesTrackerCrew;
use App\Models\RetailSalesTrackerSupply;
use App\Models\RetailSalesTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Sales Tracker', (string) RetailSalesTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Sales Tracker', (string) RetailSalesTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperlane', (string) RetailSalesTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Toronto', (string) RetailSalesTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Sales Tracker', (string) RetailSalesTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperlane', (string) RetailSalesTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
