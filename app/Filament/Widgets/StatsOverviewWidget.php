<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('المنتجات', Product::count())->color('primary'),
            Stat::make('التصنيفات', Category::count())->color('info'),
            Stat::make('المستخدمون', User::count())->color('success'),
        ];
    }
}
