<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessReportingRecord;
use App\Models\BusinessReportingParty;
use App\Models\BusinessReportingCash;
use App\Models\BusinessReportingCrew;
use App\Models\BusinessReportingSupply;
use App\Models\BusinessReportingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Reporting', (string) BusinessReportingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Reporting', (string) BusinessReportingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Elmpoint', (string) BusinessReportingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) BusinessReportingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Reporting', (string) BusinessReportingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Elmpoint', (string) BusinessReportingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
