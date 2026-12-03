<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicAccountingRecord;
use App\Models\ClinicAccountingParty;
use App\Models\ClinicAccountingCash;
use App\Models\ClinicAccountingCrew;
use App\Models\ClinicAccountingSupply;
use App\Models\ClinicAccountingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Accounting', (string) ClinicAccountingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Accounting', (string) ClinicAccountingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardyard', (string) ClinicAccountingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) ClinicAccountingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Accounting', (string) ClinicAccountingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardyard', (string) ClinicAccountingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
