<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageEventosPage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'Eventos';

    protected static string|UnitEnum|null $navigationGroup = 'Páginas';

    protected static ?int $navigationSort = 6;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'eventos';
    }

    public function getTitle(): string
    {
        return 'Eventos';
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Hero')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'title', 'label' => 'Título'],
                        ['name' => 'hero', 'label' => 'Texto hero', 'type' => 'textarea'],
                    ]),
                ]),
            Section::make('Contenido')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'memories_before', 'label' => 'Antes de italic'],
                        ['name' => 'memories_italic', 'label' => 'Palabra italic'],
                        ['name' => 'memories_after', 'label' => 'Después de italic'],
                        ['name' => 'body', 'label' => 'Cuerpo', 'type' => 'textarea'],
                        ['name' => 'alt', 'label' => 'Alt imagen'],
                    ]),
                    $this->imageUpload('main', 'Imagen principal'),
                ]),
            Section::make('Galería')
                ->schema([
                    $this->imageListRepeater('gallery', 'Imágenes de galería'),
                ]),
        ];
    }
}
