<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageExperienciasPage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'Experiencias';

    protected static string|UnitEnum|null $navigationGroup = 'Páginas';

    protected static ?int $navigationSort = 5;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'experiencias';
    }

    public function getTitle(): string
    {
        return 'Experiencias';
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
            Section::make('Experiencias')
                ->schema([
                    $this->bilingualListRepeater(
                        'experiences',
                        'Cards de experiencias',
                        ['title', 'title_html', 'description', 'alt'],
                        withImage: true,
                        withCapacity: false,
                    ),
                ]),
            Section::make('Cartelera de cine')
                ->description('Si no hay funciones cargadas, el sitio oculta el listado de la cartelera.')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'cinema', 'label' => 'Título'],
                        ['name' => 'alt_cinema', 'label' => 'Alt imagen'],
                    ]),
                    $this->imageUpload('cinema', 'Imagen cine'),
                    Repeater::make('lists.cinema')
                        ->label('Funciones')
                        ->schema([
                            TextInput::make('day.es')->label('Día (ES)')->maxLength(80),
                            TextInput::make('day.en')->label('Día (EN)')->maxLength(80),
                            TextInput::make('title.es')->label('Película (ES)')->maxLength(160),
                            TextInput::make('title.en')->label('Película (EN)')->maxLength(160),
                            TextInput::make('time')->label('Hora')->maxLength(40),
                        ])
                        ->collapsible()
                        ->defaultItems(0)
                        ->reorderable()
                        ->columnSpanFull(),
                ]),
        ];
    }
}
