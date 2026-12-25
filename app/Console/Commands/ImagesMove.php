<?php

namespace App\Console\Commands;

use App\Models\Facility;
use App\Models\News;
use App\Models\Page;
use App\Models\StudyProgram;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ImagesMove extends Command
{
    protected $signature = 'images:move
                            {--from=public : Disk sumber (lokal)}
                            {--to=s3 : Disk tujuan (Supabase Storage)}
                            {--force : Timpa berkas yang sudah ada di tujuan}
                            {--dry-run : Tampilkan rencana tanpa menyalin}';

    protected $description = 'Salin berkas gambar dari disk lokal (public) ke disk s3 (Supabase Storage) tanpa mengubah path di database';

    public function handle(): int
    {
        $fromName = $this->option('from');
        $toName = $this->option('to');
        $force = (bool) $this->option('force');
        $dryRun = (bool) $this->option('dry-run');

        $fromDisk = Storage::disk($fromName);

        $referencedPaths = $this->referencedImagePaths();
        $diskPaths = collect($fromDisk->allFiles())
            ->reject(fn (string $path) => $path === '.gitignore')
            ->values();

        $paths = $referencedPaths->merge($diskPaths)->unique()->values();

        $this->info("Memeriksa disk [{$fromName}] -> [{$toName}]");
        $this->line('Path gambar yang dirujuk database (lokal): '.$referencedPaths->count());
        $this->line('Berkas di disk sumber: '.$diskPaths->count());

        if ($paths->isEmpty()) {
            $this->info('Tidak ada berkas gambar lokal untuk dipindahkan.');

            return self::SUCCESS;
        }

        $missingS3Config = $toName === 's3' && (
            ! config('filesystems.disks.s3.bucket')
            || ! config('filesystems.disks.s3.key')
            || ! config('filesystems.disks.s3.secret')
        );

        if ($missingS3Config && ! $dryRun) {
            $this->error('Konfigurasi disk s3 belum lengkap. Isi AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, dan AWS_BUCKET di .env (Supabase Dashboard > Storage > S3 Access Keys), lalu jalankan lagi.');

            return self::FAILURE;
        }

        // Disk tujuan dibangun dari konfigurasi yang sama, tetapi lempar exception bila gagal.
        $toDisk = Storage::build(array_merge(
            config("filesystems.disks.{$toName}", []),
            ['driver' => $toName === 's3' ? 's3' : $toName, 'throw' => true],
        ));

        $moved = $skipped = $missing = $failed = 0;

        foreach ($paths as $path) {
            if (! $fromDisk->exists($path)) {
                $this->warn("Dirujuk database tetapi tidak ada di disk [{$fromName}]: {$path}");
                $missing++;

                continue;
            }

            if ($dryRun) {
                $this->line("[dry-run] Akan menyalin: {$path}");
                $moved++;

                continue;
            }

            try {
                if ($toDisk->exists($path) && ! $force) {
                    $this->line("Lewati (sudah ada di tujuan): {$path}");
                    $skipped++;

                    continue;
                }

                $stream = $fromDisk->readStream($path);
                $toDisk->put($path, $stream);

                if (is_resource($stream)) {
                    fclose($stream);
                }

                $this->line("Tersalin: {$path}");
                $moved++;
            } catch (Throwable $e) {
                $this->error("Gagal menyalin {$path}: {$e->getMessage()}");
                $failed++;
            }
        }

        $this->info("Selesai. Tersalin: {$moved}, dilewati: {$skipped}, tidak ditemukan di sumber: {$missing}, gagal: {$failed}.");
        $this->line('Path di database tidak diubah.');

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * Path gambar lokal yang dirujuk kolom image_path pada model-model konten.
     * URL eksternal (data contoh lama) dilewati.
     */
    private function referencedImagePaths(): \Illuminate\Support\Collection
    {
        $models = [News::class, Page::class, StudyProgram::class, Facility::class];

        $paths = collect();

        foreach ($models as $model) {
            $paths = $paths->merge($model::query()->pluck('image_path'));
        }

        return $paths
            ->filter(fn (?string $path) => $path !== null && $path !== '')
            ->reject(fn (string $path) => Str::startsWith($path, ['http://', 'https://', '/']))
            ->unique()
            ->values();
    }
}
