<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageHabitacionesPage;
use App\Filament\Pages\ManageHomePage;
use App\Filament\Pages\ManageSeoPage;
use App\Filament\Pages\ManageSiteCopyPage;
use App\Models\ContactInquiry;
use App\Models\PageContent;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        foreach (['/', '/nosotros', '/habitaciones', '/daypass', '/experiencias', '/eventos', '/contacto', '/gracias', '/robots.txt', '/sitemap.xml'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_admin_pages_load_and_save(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::query()->firstOrFail());

        foreach (['/admin', '/admin/contact-inquiries', '/admin/volunteer-inquiries', '/admin/manage-general-options'] as $path) {
            $this->get($path)->assertOk();
        }

        foreach ([ManageHomePage::class, ManageHabitacionesPage::class, ManageSeoPage::class, ManageSiteCopyPage::class] as $page) {
            Livewire::test($page)->call('save')->assertHasNoErrors();
        }

        $this->assertSame('images/bed.png', data_get(PageContent::for('habitaciones')->data, 'lists.rooms.0.image'));
    }

    public function test_unread_inquiries_show_new_badge(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::query()->firstOrFail());

        ContactInquiry::create(['name' => 'Prueba', 'email' => 'prueba@example.com', 'phone' => '9990000000', 'message' => 'Hola']);

        $this->get('/admin/contact-inquiries')->assertSee('Nuevo');
    }
}
