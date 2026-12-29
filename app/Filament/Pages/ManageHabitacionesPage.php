<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageHabitacionesPage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'Habitaciones';

    protected static string|UnitEnum|null $navigationGroup = 'Páginas';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'habitaciones';
    }

    public function getTitle(): string
    {
        return 'Habitaciones';
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Hero')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'title', 'label' => 'Título'],
                        ['name' => 'hero', 'label' => 'Subtítulo', 'type' => 'textarea'],
                    ]),
                ]),
            Section::make('Habitaciones')
                ->schema([
                    $this->bilingualListRepeater(
                        'rooms',
                        'Listado de habitaciones',
                        ['title', 'tagline'],
                        withImage: true,
                        withCapacity: true,
                    ),
                ]),
        ];
    }
}
