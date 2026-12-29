<?php

namespace App\Providers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend('s3', function ($app, array $config) {
            $missing = [];

            if (empty($config['key'] ?? null)) {
                $missing[] = 'AWS_ACCESS_KEY_ID';
            }

            if (empty($config['secret'] ?? null)) {
                $missing[] = 'AWS_SECRET_ACCESS_KEY';
            }

            if ($missing !== []) {
                throw new RuntimeException(
                    'Penyimpanan S3 tidak dapat digunakan karena variabel berikut kosong: '
                    .implode(', ', $missing)
                    .'. Isi variabel tersebut di environment deployment (mis. Vercel); jangan menulis nilainya di kode.'
                );
            }

            return $this->createS3Driver($config);
        });
    }
}
