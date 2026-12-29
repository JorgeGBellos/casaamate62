<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSiteCopyPage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'Textos del sitio';

    protected static string|UnitEnum|null $navigationGroup = 'Configuración';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLanguage;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'chrome';
    }

    public function getTitle(): string
    {
        return 'Textos del sitio';
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Navegación')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'nav.nosotros', 'label' => 'Nosotros'],
                        ['name' => 'nav.habitaciones', 'label' => 'Habitaciones'],
                        ['name' => 'nav.daypass', 'label' => 'Daypass'],
                        ['name' => 'nav.experiencias', 'label' => 'Experiencias'],
                        ['name' => 'nav.eventos', 'label' => 'Eventos'],
                        ['name' => 'nav.contacto', 'label' => 'Contacto'],
                    ]),
                ]),
            Section::make('Botones y etiquetas')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'common.reserve', 'label' => 'Reservar'],
                        ['name' => 'common.book', 'label' => 'Reserva'],
                        ['name' => 'common.learn_more', 'label' => 'Conoce más'],
                        ['name' => 'common.contact_us', 'label' => 'Contáctanos'],
                        ['name' => 'common.send', 'label' => 'Enviar'],
                        ['name' => 'common.gallery', 'label' => 'Galería'],
                        ['name' => 'common.back_home', 'label' => 'Regresar al inicio'],
                        ['name' => 'common.capacity', 'label' => 'Capacidad (:count)'],
                        ['name' => 'contact.maps', 'label' => 'Ver en Google Maps'],
                        ['name' => 'daypass.prev', 'label' => 'Anterior'],
                        ['name' => 'daypass.next', 'label' => 'Siguiente'],
                    ]),
                ]),
            Section::make('Barra de reserva')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'booking.check_in', 'label' => 'Check In'],
                        ['name' => 'booking.check_out', 'label' => 'Check Out'],
                        ['name' => 'booking.guests', 'label' => 'Huéspedes'],
                        ['name' => 'booking.add_code', 'label' => 'Añadir código'],
                    ]),
                ]),
            Section::make('Gracias y 404')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'gracias.title', 'label' => 'Título gracias'],
                        ['name' => 'gracias.body', 'label' => 'Texto gracias', 'type' => 'textarea'],
                        ['name' => 'errors.404_title', 'label' => 'Título 404'],
                        ['name' => 'errors.404_body', 'label' => 'Texto 404', 'type' => 'textarea'],
                    ]),
                ]),
        ];
    }
}
