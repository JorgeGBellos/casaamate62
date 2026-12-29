<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\CmsStatusWidget;
use App\Filament\Widgets\HotelWelcomeWidget;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $navigationLabel = 'Inicio';

    protected static ?string $title = 'Panel de control';

    public function getWidgets(): array
    {
        return [
            HotelWelcomeWidget::class,
            CmsStatusWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 2;
    }
}
