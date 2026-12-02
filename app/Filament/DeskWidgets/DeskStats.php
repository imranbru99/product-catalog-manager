<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProductCatalogManagerRecord;
use App\Models\ProductCatalogManagerParty;
use App\Models\ProductCatalogManagerCash;
use App\Models\ProductCatalogManagerCrew;
use App\Models\ProductCatalogManagerSupply;
use App\Models\ProductCatalogManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Product Catalog Manager', (string) ProductCatalogManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Product Catalog Manager', (string) ProductCatalogManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Maplelane', (string) ProductCatalogManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) ProductCatalogManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Product Catalog Manager', (string) ProductCatalogManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Maplelane', (string) ProductCatalogManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
