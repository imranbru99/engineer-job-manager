<?php

namespace App\Filament\DeskWidgets;

use App\Models\EngineerJobManagerRecord;
use App\Models\EngineerJobManagerParty;
use App\Models\EngineerJobManagerCash;
use App\Models\EngineerJobManagerCrew;
use App\Models\EngineerJobManagerSupply;
use App\Models\EngineerJobManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Engineer Job Manager', (string) EngineerJobManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Engineer Job Manager', (string) EngineerJobManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividgate', (string) EngineerJobManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) EngineerJobManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Engineer Job Manager', (string) EngineerJobManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividgate', (string) EngineerJobManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
