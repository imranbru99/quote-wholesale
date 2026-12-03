<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuoteWholesaleRecord;
use App\Models\QuoteWholesaleParty;
use App\Models\QuoteWholesaleCash;
use App\Models\QuoteWholesaleCrew;
use App\Models\QuoteWholesaleSupply;
use App\Models\QuoteWholesaleDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Quote Wholesale', (string) QuoteWholesaleRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Quote Wholesale', (string) QuoteWholesaleParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Fielddock', (string) QuoteWholesaleCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) QuoteWholesaleCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Quote Wholesale', (string) QuoteWholesaleSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fielddock', (string) QuoteWholesaleDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
