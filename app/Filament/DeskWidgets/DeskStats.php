<?php

namespace App\Filament\DeskWidgets;

use App\Models\VeterinaryClinicOpsRecord;
use App\Models\VeterinaryClinicOpsParty;
use App\Models\VeterinaryClinicOpsCash;
use App\Models\VeterinaryClinicOpsCrew;
use App\Models\VeterinaryClinicOpsSupply;
use App\Models\VeterinaryClinicOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Veterinary Clinic', (string) VeterinaryClinicOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Veterinary Clinic', (string) VeterinaryClinicOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanterndock', (string) VeterinaryClinicOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) VeterinaryClinicOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Veterinary Clinic', (string) VeterinaryClinicOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanterndock', (string) VeterinaryClinicOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
