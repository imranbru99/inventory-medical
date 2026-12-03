<?php

namespace App\Filament\DeskWidgets;

use App\Models\InventoryMedicalRecord;
use App\Models\InventoryMedicalParty;
use App\Models\InventoryMedicalCash;
use App\Models\InventoryMedicalCrew;
use App\Models\InventoryMedicalSupply;
use App\Models\InventoryMedicalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Inventory Medical', (string) InventoryMedicalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Inventory Medical', (string) InventoryMedicalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumenandco', (string) InventoryMedicalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Cairo', (string) InventoryMedicalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Inventory Medical', (string) InventoryMedicalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumenandco', (string) InventoryMedicalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live diary rows')->color('primary'),
        ];
    }
}
