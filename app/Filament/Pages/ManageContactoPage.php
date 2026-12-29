<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\ManagesPageContent;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageContactoPage extends Page
{
    use ManagesPageContent;

    protected static ?string $navigationLabel = 'Contacto';

    protected static string|UnitEnum|null $navigationGroup = 'Páginas';

    protected static ?int $navigationSort = 7;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected string $view = 'filament.pages.manage-page-content';

    public static function pageKey(): string
    {
        return 'contacto';
    }

    public function getTitle(): string
    {
        return 'Contacto';
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Columna izquierda')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'info_title', 'label' => 'Título info'],
                        ['name' => 'check_in', 'label' => 'Check-in'],
                        ['name' => 'check_out', 'label' => 'Check-out'],
                    ]),
                    $this->imageUpload('hero', 'Imagen de fondo'),
                ]),
            Section::make('Formulario')
                ->schema([
                    $this->localeTabs([
                        ['name' => 'title', 'label' => 'Título'],
                        ['name' => 'intro', 'label' => 'Intro', 'type' => 'textarea'],
                        ['name' => 'name', 'label' => 'Label nombre'],
                        ['name' => 'name_ph', 'label' => 'Placeholder nombre'],
                        ['name' => 'email', 'label' => 'Label email'],
                        ['name' => 'email_ph', 'label' => 'Placeholder email'],
                        ['name' => 'phone', 'label' => 'Label teléfono'],
                        ['name' => 'phone_ph', 'label' => 'Placeholder teléfono'],
                        ['name' => 'message', 'label' => 'Label mensaje'],
                        ['name' => 'message_ph', 'label' => 'Placeholder mensaje'],
                    ]),
                ]),
        ];
    }
}
