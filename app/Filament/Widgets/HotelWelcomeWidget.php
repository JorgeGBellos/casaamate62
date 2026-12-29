<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class HotelWelcomeWidget extends Widget
{
    protected string $view = 'filament.widgets.hotel-welcome';

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;
}
