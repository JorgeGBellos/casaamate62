<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageDaypassPage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'Daypass';

    protected static string|UnitEnum|null $navigationGroup = 'Páginas';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSun;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'daypass';
    }

    public function getTitle(): string
    {
        return 'Daypass';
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
            Section::make('Información')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'available', 'label' => 'Disponible'],
                        ['name' => 'available_of', 'label' => 'de (italic)'],
                        ['name' => 'available_days', 'label' => 'Días'],
                        ['name' => 'hours', 'label' => 'Horarios'],
                        ['name' => 'price', 'label' => 'Precio'],
                        ['name' => 'includes', 'label' => 'Incluye'],
                        ['name' => 'note', 'label' => 'Nota'],
                        ['name' => 'alt', 'label' => 'Alt imagen'],
                    ]),
                    $this->imageUpload('info', 'Imagen principal'),
                ]),
            Section::make('Acceso a')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'access', 'label' => 'Título sección'],
                    ]),
                    $this->bilingualListRepeater(
                        'access',
                        'Items del carrusel',
                        ['title'],
                        withImage: true,
                        withCapacity: false,
                    ),
                ]),
            Section::make('Galería')
                ->schema([
                    $this->imageListRepeater('gallery', 'Imágenes de galería'),
                ]),
            Section::make('Co-Work')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'cowork', 'label' => 'Título'],
                        ['name' => 'cowork_title', 'label' => 'Subtítulo (antes de italic)'],
                        ['name' => 'cowork_title_italic', 'label' => 'Subtítulo italic'],
                        ['name' => 'cowork_hours', 'label' => 'Horarios'],
                        ['name' => 'cowork_price', 'label' => 'Precio'],
                        ['name' => 'cowork_cta', 'label' => 'CTA texto'],
                        ['name' => 'cowork_note', 'label' => 'Nota'],
                        ['name' => 'alt_cowork', 'label' => 'Alt imagen'],
                    ]),
                    $this->videoUpload('cowork', 'Video Co-Work'),
                    $this->imageUpload('cowork', 'Imagen Co-Work (fallback / poster)'),
                ]),
        ];
    }
}
