<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = config('app.admin_password') ?: (app()->isProduction() ? Str::password(16) : 'password');

        $admin = User::query()->firstOrCreate(
            ['email' => config('app.admin_email')],
            [
                'name' => 'Administrador',
                'password' => $password,
                'is_admin' => true,
            ],
        );

        if ($admin->wasRecentlyCreated && app()->isProduction() && ! config('app.admin_password')) {
            $this->command?->warn("Contraseña temporal de {$admin->email}: {$password}");
        }

        $this->call([
            PageContentSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
