<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\SiteSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageGeneralOptions extends Page
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected static ?string $navigationLabel = 'Opciones generales';

    protected static string|UnitEnum|null $navigationGroup = 'Configuración';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected string $view = 'filament.pages.manage-page-content';

    public function getTitle(): string
    {
        return 'Opciones generales';
    }

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->data ?? SiteSetting::defaults());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    Section::make('Contacto')
                        ->description('Datos que se muestran en footer, contacto y CTAs del sitio.')
                        ->schema([
                            TextInput::make('phone')
                                ->label('Teléfono (visible)')
                                ->placeholder('+52 (999) 649 1257')
                                ->required()
                                ->maxLength(60),
                            TextInput::make('phone_href')
                                ->label('Enlace tel:')
                                ->placeholder('tel:+529996491257')
                                ->helperText('Formato para el enlace clickeable. Incluye el prefijo tel:.')
                                ->maxLength(60),
                            TextInput::make('whatsapp')
                                ->label('WhatsApp')
                                ->placeholder('529996491257')
                                ->helperText('Solo dígitos con código de país (sin + ni espacios).')
                                ->maxLength(20),
                            TextInput::make('email')
                                ->label('Correo')
                                ->email()
                                ->required()
                                ->maxLength(120),
                            Textarea::make('address')
                                ->label('Dirección (texto completo)')
                                ->rows(2)
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->columns(2),

                    Section::make('Horarios')
                        ->schema([
                            Tabs::make('Idioma')
                                ->tabs([
                                    Tab::make('Español')->schema([
                                        TextInput::make('hours.es')
                                            ->label('Horario de recepción')
                                            ->placeholder('Recepción: 7am - 11pm')
                                            ->maxLength(120),
                                    ]),
                                    Tab::make('English')->schema([
                                        TextInput::make('hours.en')
                                            ->label('Reception hours')
                                            ->placeholder('Reception: 7am - 11pm')
                                            ->maxLength(120),
                                    ]),
                                ]),
                        ]),

                    Section::make('Redes sociales')
                        ->schema([
                            TextInput::make('instagram')
                                ->label('Instagram')
                                ->url()
                                ->nullable()
                                ->placeholder('https://www.instagram.com/casaamate62')
                                ->maxLength(255),
                            TextInput::make('facebook')
                                ->label('Facebook')
                                ->url()
                                ->nullable()
                                ->placeholder('https://www.facebook.com/...')
                                ->maxLength(255),
                        ])
                        ->columns(2),

                    Section::make('Mapa')
                        ->description('Enlace a Google Maps y, opcionalmente, el iframe embed para la página de contacto.')
                        ->schema([
                            TextInput::make('maps_url')
                                ->label('URL de Google Maps')
                                ->url()
                                ->nullable()
                                ->placeholder('https://maps.google.com/...')
                                ->maxLength(500)
                                ->columnSpanFull(),
                            Textarea::make('maps_embed')
                                ->label('Embed iframe (HTML)')
                                ->helperText('Pega el código iframe de Google Maps. Si está vacío, solo se usa el enlace.')
                                ->rows(4)
                                ->nullable()
                                ->columnSpanFull(),
                        ]),

                    Section::make('Dirección estructurada (SEO)')
                        ->description('Usada en el JSON-LD del sitio. Puede diferir del texto visible del footer.')
                        ->collapsed()
                        ->schema([
                            TextInput::make('street')->label('Calle')->maxLength(120),
                            TextInput::make('locality')->label('Ciudad')->maxLength(80),
                            TextInput::make('region')->label('Estado / región')->maxLength(80),
                            TextInput::make('postal')->label('C.P.')->maxLength(20),
                            TextInput::make('country')->label('País (ISO)')->maxLength(2)->placeholder('MX'),
                            TextInput::make('latitude')->label('Latitud')->maxLength(30),
                            TextInput::make('longitude')->label('Longitud')->maxLength(30),
                        ])
                        ->columns(2),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Guardar')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach (['facebook', 'instagram', 'maps_url', 'maps_embed', 'phone_href', 'whatsapp'] as $nullable) {
            $state[$nullable] = filled($state[$nullable] ?? null) ? trim((string) $state[$nullable]) : '';
        }

        $record = SiteSetting::current();
        $record->data = array_replace_recursive(SiteSetting::defaults(), $state);
        $record->save();

        SiteSettings::clearCache();

        Notification::make()
            ->success()
            ->title('Opciones guardadas')
            ->body('Los datos generales del negocio ya están actualizados en el sitio.')
            ->send();
    }
}
