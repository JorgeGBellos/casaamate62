<?php

namespace App\Filament\Pages\Concerns;

use App\Models\PageContent;
use App\Support\PageContentDefaults;
use App\Support\PageContentResolver;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

/**
 * @property-read Schema $form
 */
trait ManagesPageContent
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    abstract public static function pageKey(): string;

    public function mount(): void
    {
        $record = $this->getRecord();
        $defaults = PageContentDefaults::for(static::pageKey());
        $merged = PageContentDefaults::merge($defaults, $record->data ?? []);

        $this->form->fill([
            'texts' => $merged['texts'] ?? ['es' => [], 'en' => []],
            'images' => $this->uploadsOnly($merged['images'] ?? []),
            'videos' => $this->uploadsOnly($merged['videos'] ?? []),
            'lists' => $this->uploadsOnlyLists($merged['lists'] ?? []),
            'flags' => $merged['flags'] ?? [],
        ]);
    }

    /**
     * FileUpload reads the public disk. Keep original public/ assets out of the field
     * so the form does not break; save() restores them when no new file is uploaded.
     *
     * @param  array<string, mixed>  $media
     * @return array<string, mixed>
     */
    protected function uploadsOnly(array $media): array
    {
        return collect($media)
            ->map(fn ($path) => $this->isStoredUpload($path) ? $path : null)
            ->all();
    }

    /**
     * @param  array<string, mixed>  $lists
     * @return array<string, mixed>
     */
    protected function uploadsOnlyLists(array $lists): array
    {
        return collect($lists)->map(function ($items) {
            if (! is_array($items)) {
                return $items;
            }

            return collect($items)->map(function ($item) {
                if (is_array($item) && isset($item['image']) && ! $this->isStoredUpload($item['image'])) {
                    $item['image'] = null;
                }

                return $item;
            })->all();
        })->all();
    }

    protected function isStoredUpload(mixed $path): bool
    {
        return is_string($path)
            && $path !== ''
            && ! str_starts_with($path, 'images/')
            && ! str_starts_with($path, 'videos/');
    }

    public function getRecord(): PageContent
    {
        return PageContent::for(static::pageKey());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make($this->contentSections())
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('preview')
                                ->label('Ver página')
                                ->url(fn (): string => $this->previewUrl())
                                ->openUrlInNewTab()
                                ->color('gray'),
                            Action::make('save')
                                ->label('Guardar')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ]),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * @return array<int, Component>
     */
    abstract protected function contentSections(): array;

    public function previewUrl(): string
    {
        $page = static::pageKey();

        return route(in_array($page, ['seo', 'chrome'], true) ? 'home' : $page);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $record = $this->getRecord();

        $images = collect($state['images'] ?? [])
            ->map(fn ($value) => is_array($value) ? ($value[0] ?? null) : $value)
            ->filter(fn ($value) => filled($value))
            ->all();

        $videos = collect($state['videos'] ?? [])
            ->map(fn ($value) => is_array($value) ? ($value[0] ?? null) : $value)
            ->filter(fn ($value) => filled($value))
            ->all();

        $lists = collect($state['lists'] ?? [])
            ->map(function ($items) {
                if (! is_array($items)) {
                    return [];
                }

                return collect($items)->map(function ($item) {
                    if (isset($item['image']) && is_array($item['image'])) {
                        $item['image'] = $item['image'][0] ?? null;
                    }

                    return $item;
                })->all();
            })
            ->all();

        $defaults = PageContentDefaults::for(static::pageKey());
        $previous = $record->data ?? [];

        $images = static::preserveMediaMap($images, $previous['images'] ?? [], $defaults['images'] ?? []);
        $videos = static::preserveMediaMap($videos, $previous['videos'] ?? [], $defaults['videos'] ?? []);
        $lists = static::preserveListImages($lists, $previous['lists'] ?? [], $defaults['lists'] ?? []);

        $payload = [
            'texts' => $state['texts'] ?? [],
            'images' => $images,
            'videos' => $videos,
            'lists' => $lists,
        ];

        if (isset($state['flags']) && is_array($state['flags'])) {
            $payload['flags'] = $state['flags'];
        } elseif (isset($record->data['flags'])) {
            $payload['flags'] = $record->data['flags'];
        }

        $record->is_active = true;
        $record->data = $payload;
        $record->save();

        PageContentResolver::clearCache();

        Notification::make()
            ->success()
            ->title('Página guardada')
            ->body('Los cambios ya están publicados en el sitio.')
            ->send();
    }

    /**
     * @param  array<int, array{name: string, label: string, type?: string, rows?: int, max?: int}>  $fields
     */
    protected function localeTabs(array $fields): Tabs
    {
        $build = function (string $locale) use ($fields): array {
            return collect($fields)->map(function (array $field) use ($locale) {
                $name = "texts.{$locale}.{$field['name']}";
                $type = $field['type'] ?? 'input';

                if ($type === 'textarea') {
                    return Textarea::make($name)
                        ->label($field['label'])
                        ->rows($field['rows'] ?? 3);
                }

                return TextInput::make($name)
                    ->label($field['label'])
                    ->maxLength($field['max'] ?? 255);
            })->all();
        };

        return Tabs::make('Idioma')
            ->tabs([
                Tab::make('Español')->schema($build('es')),
                Tab::make('English')->schema($build('en')),
            ]);
    }

    protected function imageUpload(string $key, string $label): FileUpload
    {
        return FileUpload::make("images.{$key}")
            ->label($label)
            ->image()
            ->disk('public')
            ->directory('cms/'.static::pageKey())
            ->visibility('public')
            ->imageEditor()
            ->maxSize(5120)
            ->helperText('Si no hay imagen nueva, se conserva la actual o el diseño original. Máx. 5 MB.');
    }

    protected function videoUpload(string $key, string $label): FileUpload
    {
        return FileUpload::make("videos.{$key}")
            ->label($label)
            ->acceptedFileTypes([
                'video/mp4',
                'video/webm',
                'video/quicktime',
            ])
            ->disk('public')
            ->directory('cms/'.static::pageKey().'/videos')
            ->visibility('public')
            ->maxSize(81920)
            ->helperText('MP4 / WebM. Si no hay video, se usa la imagen. Máx. 80 MB.');
    }

    /**
     * @param  array<int, string>  $textKeys
     */
    protected function bilingualListRepeater(
        string $listKey,
        string $label,
        array $textKeys,
        bool $withImage = true,
        bool $withCapacity = false,
    ): Repeater {
        $schema = [];

        $labels = [
            'title' => 'Título',
            'title_html' => 'Título con formato HTML',
            'tagline' => 'Subtítulo',
            'description' => 'Descripción',
            'alt' => 'Texto alternativo de la imagen',
        ];

        foreach ($textKeys as $textKey) {
            $textLabel = $labels[$textKey] ?? ucfirst($textKey);
            $schema[] = TextInput::make("{$textKey}.es")
                ->label($textLabel.' (ES)')
                ->maxLength(500);
            $schema[] = TextInput::make("{$textKey}.en")
                ->label($textLabel.' (EN)')
                ->maxLength(500);
        }

        if ($withCapacity) {
            $schema[] = TextInput::make('capacity')
                ->label('Capacidad')
                ->numeric()
                ->minValue(1)
                ->maxValue(20);
        }

        if ($withImage) {
            $schema[] = FileUpload::make('image')
                ->label('Imagen')
                ->image()
                ->disk('public')
                ->directory('cms/'.static::pageKey())
                ->visibility('public')
                ->imageEditor()
                ->maxSize(5120)
                ->helperText('Si no subes una imagen nueva, se conserva la actual. Máx. 5 MB.');
        }

        return Repeater::make("lists.{$listKey}")
            ->label($label)
            ->schema($schema)
            ->collapsible()
            ->itemLabel(fn (array $state): ?string => $state['title']['es'] ?? $state['title']['en'] ?? null)
            ->defaultItems(0)
            ->reorderable()
            ->columnSpanFull();
    }

    /**
     * @param  array<string, mixed>  $incoming
     * @param  array<string, mixed>  $previous
     * @param  array<string, mixed>  $defaults
     * @return array<string, mixed>
     */
    protected static function preserveMediaMap(array $incoming, array $previous, array $defaults): array
    {
        foreach (array_unique([...array_keys($previous), ...array_keys($defaults)]) as $key) {
            if (! filled($incoming[$key] ?? null)) {
                $incoming[$key] = $previous[$key] ?? $defaults[$key] ?? null;
            }
        }

        return collect($incoming)->filter(fn ($value) => filled($value))->all();
    }

    /**
     * @param  array<string, mixed>  $incoming
     * @param  array<string, mixed>  $previous
     * @param  array<string, mixed>  $defaults
     * @return array<string, mixed>
     */
    protected static function preserveListImages(array $incoming, array $previous, array $defaults): array
    {
        foreach ($incoming as $listKey => $items) {
            if (! is_array($items)) {
                continue;
            }

            $incoming[$listKey] = collect($items)->map(function ($item, $index) use ($previous, $defaults, $listKey) {
                if (! is_array($item)) {
                    return $item;
                }

                if (! filled($item['image'] ?? null)) {
                    $item['image'] = data_get($previous, "{$listKey}.{$index}.image")
                        ?? data_get($defaults, "{$listKey}.{$index}.image");
                }

                return $item;
            })->all();
        }

        return $incoming;
    }

    protected function imageListRepeater(string $listKey, string $label): Repeater
    {
        return Repeater::make("lists.{$listKey}")
            ->label($label)
            ->schema([
                FileUpload::make('image')
                    ->label('Imagen')
                    ->image()
                    ->disk('public')
                    ->directory('cms/'.static::pageKey())
                    ->visibility('public')
                    ->imageEditor()
                    ->maxSize(5120),
            ])
            ->collapsible()
            ->defaultItems(0)
            ->reorderable()
            ->columnSpanFull();
    }
}
