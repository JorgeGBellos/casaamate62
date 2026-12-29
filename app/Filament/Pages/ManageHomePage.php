<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageHomePage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'Home';

    protected static string|UnitEnum|null $navigationGroup = 'Páginas';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'home';
    }

    public function getTitle(): string
    {
        return 'Home';
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Hero')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'hero_line1', 'label' => 'Línea 1'],
                        ['name' => 'hero_line2', 'label' => 'Línea italic'],
                        ['name' => 'hero_line3', 'label' => 'Línea 3'],
                    ]),
                    $this->videoUpload('hero', 'Video de fondo hero'),
                    $this->imageUpload('hero', 'Imagen de fondo hero (fallback / poster)'),
                ]),
            Section::make('Intro')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'intro_title', 'label' => 'Título'],
                        ['name' => 'intro_p1', 'label' => 'Párrafo 1', 'type' => 'textarea'],
                        ['name' => 'intro_p2', 'label' => 'Párrafo 2', 'type' => 'textarea'],
                        ['name' => 'alt_facade', 'label' => 'Alt imagen'],
                    ]),
                    $this->imageUpload('intro', 'Imagen intro'),
                ]),
            Section::make('Habitaciones (banner)')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'rooms_title', 'label' => 'Título'],
                        ['name' => 'rooms_subtitle', 'label' => 'Subtítulo'],
                    ]),
                    $this->imageUpload('rooms', 'Imagen de fondo'),
                ]),
            Section::make('Daypass (columna)')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'daypass_title_before', 'label' => 'Título antes de italic'],
                        ['name' => 'daypass_days', 'label' => 'Días'],
                        ['name' => 'daypass_hours', 'label' => 'Horario'],
                        ['name' => 'daypass_price', 'label' => 'Precio'],
                        ['name' => 'daypass_includes', 'label' => 'Incluye'],
                        ['name' => 'daypass_note', 'label' => 'Nota'],
                    ]),
                    $this->videoUpload('daypass', 'Video columna Daypass'),
                    $this->imageUpload('daypass', 'Imagen columna Daypass (fallback / poster)'),
                ]),
            Section::make('Co-work (columna)')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'cowork_title_before', 'label' => 'Título antes de italic'],
                        ['name' => 'cowork_reserve', 'label' => 'Texto reserva'],
                        ['name' => 'cowork_note', 'label' => 'Nota'],
                    ]),
                    $this->videoUpload('cowork', 'Video columna Co-work'),
                    $this->imageUpload('cowork', 'Imagen columna Co-work (fallback / poster)'),
                ]),
            Section::make('Talleres')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'workshops_title', 'label' => 'Título'],
                        ['name' => 'workshops_body', 'label' => 'Cuerpo', 'type' => 'textarea'],
                        ['name' => 'alt_workshops', 'label' => 'Alt imagen'],
                    ]),
                    $this->imageUpload('workshops', 'Imagen talleres'),
                ]),
            Section::make('Eventos (banner)')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'events_title', 'label' => 'Título'],
                        ['name' => 'events_subtitle', 'label' => 'Subtítulo'],
                    ]),
                    $this->imageUpload('events', 'Imagen de fondo'),
                ]),
            Section::make('Galería')
                ->schema([
                    $this->imageListRepeater('gallery', 'Imágenes de galería'),
                ]),
        ];
    }
}
