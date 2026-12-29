<?php

namespace App\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $publicPath = $this->resolvePublicPath();

        if ($publicPath !== null) {
            $this->app->usePublicPath($publicPath);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(fn (): Password => Password::min(10)->letters()->numbers());

        // Livewire caps temporary uploads at 12 MB by default; the CMS accepts videos up to 80 MB.
        config(['livewire.temporary_file_upload.rules' => ['required', 'file', 'max:81920']]);

        $this->useWebRootStorage();
    }

    /**
     * When the web root lives outside the app (shared hosting without symlinks),
     * store CMS uploads directly in the public storage folder.
     */
    protected function useWebRootStorage(): void
    {
        $publicPath = realpath(public_path());
        $defaultPublic = realpath(base_path('public'));

        if ($publicPath === false || $publicPath === $defaultPublic) {
            return;
        }

        $legacy = storage_path('app/public');
        $target = $publicPath.DIRECTORY_SEPARATOR.'storage';

        if (! is_dir($target) && ! @File::makeDirectory($target, 0755, true)) {
            return;
        }

        if (realpath($target) === realpath($legacy) || ! is_writable($target)) {
            return;
        }

        config(['filesystems.disks.public.root' => $target]);
        Storage::forgetDisk('public');

        $htaccess = $target.DIRECTORY_SEPARATOR.'.htaccess';
        if (! is_file($htaccess)) {
            File::put($htaccess, "<FilesMatch \"\\.(php|phtml|phar|php\\d)$\">\n    Require all denied\n</FilesMatch>\n");
        }

        $marker = $target.DIRECTORY_SEPARATOR.'.migrated';
        if (! is_file($marker)) {
            $source = $legacy.DIRECTORY_SEPARATOR.'cms';
            if (is_dir($source)) {
                foreach (File::allFiles($source) as $file) {
                    $destination = $target.DIRECTORY_SEPARATOR.'cms'.DIRECTORY_SEPARATOR.$file->getRelativePathname();
                    if (! is_file($destination)) {
                        File::ensureDirectoryExists(dirname($destination));
                        File::copy($file->getPathname(), $destination);
                    }
                }
            }
            File::put($marker, now()->toIso8601String());
        }
    }

    /**
     * Shared hosting layout: the web root can live outside the app folder.
     * Prefer PUBLIC_PATH from the environment; otherwise auto-detect a sibling public_html.
     */
    protected function resolvePublicPath(): ?string
    {
        // env() is unreliable when config is cached — also check $_ENV / getenv.
        $configured = $_ENV['PUBLIC_PATH'] ?? $_SERVER['PUBLIC_PATH'] ?? getenv('PUBLIC_PATH') ?: null;

        if (! is_string($configured) || $configured === '') {
            $configured = env('PUBLIC_PATH');
        }

        if (is_string($configured) && $configured !== '') {
            $resolved = base_path($configured);

            return is_dir($resolved) ? $resolved : null;
        }

        $sibling = dirname(base_path()).DIRECTORY_SEPARATOR.'public_html';

        if (is_dir($sibling) && is_file($sibling.DIRECTORY_SEPARATOR.'index.php')) {
            return $sibling;
        }

        return null;
    }
}
