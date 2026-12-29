<?php

namespace App\Filament\Widgets;

use App\Models\ContactInquiry;
use App\Models\PageContent;
use App\Models\VolunteerInquiry;
use Filament\Widgets\Widget;

class CmsStatusWidget extends Widget
{
    protected string $view = 'filament.widgets.cms-status';

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        foreach (PageContent::PAGES as $page) {
            PageContent::for($page);
        }

        $pages = PageContent::query()
            ->orderBy('page')
            ->get(['page', 'updated_at']);

        return [
            'pages' => $pages,
            'totalCount' => $pages->count(),
            'contacts' => ContactInquiry::query()->whereNull('read_at')->count(),
            'volunteers' => VolunteerInquiry::query()->whereNull('read_at')->count(),
            'pageRoutes' => [
                'home' => 'manage-home-page',
                'nosotros' => 'manage-nosotros-page',
                'habitaciones' => 'manage-habitaciones-page',
                'daypass' => 'manage-daypass-page',
                'experiencias' => 'manage-experiencias-page',
                'eventos' => 'manage-eventos-page',
                'contacto' => 'manage-contacto-page',
                'chrome' => 'manage-site-copy-page',
                'seo' => 'manage-seo-page',
            ],
            'pageLabels' => [
                'home' => 'Home',
                'nosotros' => 'Nosotros',
                'habitaciones' => 'Habitaciones',
                'daypass' => 'Daypass',
                'experiencias' => 'Experiencias',
                'eventos' => 'Eventos',
                'contacto' => 'Contacto',
                'chrome' => 'Textos del sitio',
                'seo' => 'SEO',
            ],
        ];
    }
}
