<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Forms\Components\Toggle;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSeoPage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'SEO';

    protected static string|UnitEnum|null $navigationGroup = 'Configuración';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'seo';
    }

    public function getTitle(): string
    {
        return 'SEO del sitio';
    }

    protected function contentSections(): array
    {
        $pages = [
            'home' => 'Home',
            'nosotros' => 'Nosotros',
            'habitaciones' => 'Habitaciones',
            'daypass' => 'Daypass',
            'experiencias' => 'Experiencias',
            'eventos' => 'Eventos',
            'contacto' => 'Contacto',
            'gracias' => 'Gracias',
        ];

        $pageFields = [];
        foreach ($pages as $key => $label) {
            $pageFields[] = [
                'name' => "{$key}_title",
                'label' => "{$label} — Title",
            ];
            $pageFields[] = [
                'name' => "{$key}_description",
                'label' => "{$label} — Description",
                'type' => 'textarea',
                'rows' => 3,
            ];
        }

        return [
            Section::make('Global')
                ->description('Si dejas un campo vacío, el sitio usa el texto por defecto.')
                ->schema([
                    Toggle::make('flags.robots_index')
                        ->label('Permitir indexación (robots index)')
                        ->helperText('Si se desactiva, todas las páginas públicas llevan noindex.'),
                    $this->localeTabs([
                        ['name' => 'site_name', 'label' => 'Nombre del sitio'],
                        ['name' => 'default_title', 'label' => 'Title por defecto'],
                        ['name' => 'default_description', 'label' => 'Description por defecto', 'type' => 'textarea'],
                        ['name' => 'keywords', 'label' => 'Keywords'],
                        ['name' => 'twitter_handle', 'label' => 'Twitter / X (@handle)'],
                        ['name' => 'google_site_verification', 'label' => 'Google Search Console verification'],
                    ]),
                    $this->imageUpload('og_image', 'Imagen Open Graph por defecto'),
                ]),
            Section::make('Meta por página')
                ->collapsed()
                ->schema([
                    $this->localeTabs($pageFields),
                ]),
        ];
    }
}
