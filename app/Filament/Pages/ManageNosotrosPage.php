<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageNosotrosPage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'Nosotros';

    protected static string|UnitEnum|null $navigationGroup = 'Páginas';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'nosotros';
    }

    public function getTitle(): string
    {
        return 'Nosotros';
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
                    $this->videoUpload('hero', 'Video columna imagen'),
                    $this->imageUpload('hero', 'Imagen de fondo (fallback / poster)'),
                ]),
            Section::make('Texto principal')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'p1', 'label' => 'Párrafo 1', 'type' => 'textarea'],
                        ['name' => 'p2', 'label' => 'Párrafo 2', 'type' => 'textarea'],
                        ['name' => 'p3', 'label' => 'Párrafo 3', 'type' => 'textarea'],
                    ]),
                ]),
            Section::make('Galería')
                ->schema([
                    $this->imageListRepeater('gallery', 'Imágenes de galería'),
                ]),
            Section::make('Voluntariado')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'volunteer_title', 'label' => 'Título (antes de italic)'],
                        ['name' => 'volunteer_title_italic', 'label' => 'Título italic'],
                        ['name' => 'volunteer_p1', 'label' => 'Párrafo 1', 'type' => 'textarea'],
                        ['name' => 'volunteer_p2', 'label' => 'Párrafo 2', 'type' => 'textarea'],
                        ['name' => 'alt_patio', 'label' => 'Alt imagen'],
                        ['name' => 'form_title', 'label' => 'Título formulario'],
                        ['name' => 'form_subtitle', 'label' => 'Subtítulo formulario'],
                        ['name' => 'name', 'label' => 'Label nombre'],
                        ['name' => 'name_ph', 'label' => 'Placeholder nombre'],
                        ['name' => 'email', 'label' => 'Label email'],
                        ['name' => 'email_ph', 'label' => 'Placeholder email'],
                        ['name' => 'phone', 'label' => 'Label teléfono'],
                        ['name' => 'phone_ph', 'label' => 'Placeholder teléfono'],
                        ['name' => 'month', 'label' => 'Label mes'],
                        ['name' => 'month_placeholder', 'label' => 'Placeholder mes'],
                    ]),
                    $this->imageUpload('volunteer', 'Imagen voluntariado'),
                ]),
        ];
    }
}
