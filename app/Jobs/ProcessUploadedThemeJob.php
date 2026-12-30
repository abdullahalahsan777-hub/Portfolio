<?php

namespace App\Jobs;

use App\Models\SiteSetting;
use App\Services\ThemePackageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessUploadedThemeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 300;

    /**
     * @param array<string, mixed> $meta
     */
    public function __construct(
        public string $jobId,
        public string $queuedZipPath,
        public array $meta = [],
        public ?int $userId = null
    ) {}

    /**
     * Unpack, analyze pages, create views/CSS/JS, generate theme seeder, seed DB, and remove temp ZIP.
     */
    public function handle(ThemePackageService $themeService): void
    {
        $themeTitle = (string) ($this->meta['theme_title'] ?? ($this->meta['theme_name'] ?? 'Uploaded Theme'));
        $zipName = (string) ($this->meta['original_zip_name'] ?? basename($this->queuedZipPath));

        SiteSetting::upsertThemeUploadJob($this->jobId, [
            'action' => 'upload',
            'status' => 'processing',
            'stage' => 'Queue worker started: validating ZIP, unpacking HTML/assets, and converting icons...',
            'started_at' => now()->toDateTimeString(),
        ]);

        $themeService->notifyThemeEvent(
            'upload.processing',
            "Theme Queue Worker Started (2/7): {$themeTitle}",
            "Background queue worker picked up '{$zipName}' and started ZIP unpacking, page analysis, and React SVG conversion.",
            $this->userId,
            [
                'action' => 'upload',
                'step' => 2,
                'total_steps' => 7,
                'job_id' => $this->jobId,
                'theme_title' => $themeTitle,
                'zip_filename' => $zipName,
            ],
            'settings',
            'blue',
            true
        );

        try {
            $installed = $themeService->installFromZipPath(
                $this->queuedZipPath,
                $this->meta,
                true,
                $this->jobId
            );

            SiteSetting::upsertThemeUploadJob($this->jobId, [
                'action' => 'upload',
                'status' => 'completed',
                'stage' => 'Installed, activated, seeded into the database, quality checks completed, and temporary ZIP removed.',
                'theme_key' => $installed['theme_key'],
                'theme_title' => $installed['name'],
                'seeder_file' => $installed['seeder_file'] ?? null,
                'seeded_summary' => $installed['seeded_summary'] ?? [],
                'pages_count' => count($installed['pages'] ?? []),
                'error_message' => null,
                'finished_at' => now()->toDateTimeString(),
            ]);

            $themeService->notifyThemeEvent(
                'upload.completed',
                "Theme Installed & Active (7/7): {$installed['name']}",
                "Theme \"{$installed['name']}\" (key: {$installed['theme_key']}) has finished installing and is now active on the live site. It includes " . count($installed['plugins'] ?? []) . " bundled plugin(s), database seeder {$installed['seeder_file']}, full layout/contrast checks, and cleanup of the temporary upload archive.",
                $this->userId,
                [
                    'action' => 'upload',
                    'step' => 7,
                    'total_steps' => 7,
                    'job_id' => $this->jobId,
                    'theme_key' => $installed['theme_key'],
                    'theme_title' => $installed['name'],
                    'seeder_file' => $installed['seeder_file'] ?? null,
                ],
                'settings',
                'emerald',
                true
            );
        } catch (\Throwable $e) {
            if (File::exists($this->queuedZipPath)) {
                File::delete($this->queuedZipPath);
            }

            SiteSetting::upsertThemeUploadJob($this->jobId, [
                'action' => 'upload',
                'status' => 'failed',
                'stage' => 'Theme installation failed.',
                'error_message' => Str::limit($e->getMessage(), 500),
                'finished_at' => now()->toDateTimeString(),
            ]);

            $themeService->notifyThemeEvent(
                'upload.failed',
                "Theme Upload Failed: {$themeTitle}",
                Str::limit($e->getMessage(), 220),
                $this->userId,
                [
                    'action' => 'upload',
                    'step' => 'failed',
                    'job_id' => $this->jobId,
                    'theme_title' => $themeTitle,
                ],
                'warning',
                'rose',
                true
            );

            Log::error("ProcessUploadedThemeJob [{$this->jobId}] failed: {$e->getMessage()}");
        }
    }

    /**
     * Handle fatal queue worker timeout or uncaught failure so Admins and Superadmins are still notified.
     */
    public function failed(\Throwable $exception): void
    {
        if (File::exists($this->queuedZipPath)) {
            File::delete($this->queuedZipPath);
        }

        SiteSetting::upsertThemeUploadJob($this->jobId, [
            'action' => 'upload',
            'status' => 'failed',
            'stage' => 'Queue worker terminated unexpectedly.',
            'error_message' => Str::limit($exception->getMessage(), 500),
            'finished_at' => now()->toDateTimeString(),
        ]);

        $themeTitle = (string) ($this->meta['theme_title'] ?? ($this->meta['theme_name'] ?? 'Uploaded Theme'));
        try {
            app(ThemePackageService::class)->notifyThemeEvent(
                'upload.failed',
                "Theme Queue Worker Crashed: {$themeTitle}",
                Str::limit($exception->getMessage(), 220),
                $this->userId,
                [
                    'action' => 'upload',
                    'step' => 'failed',
                    'job_id' => $this->jobId,
                    'theme_title' => $themeTitle,
                ],
                'warning',
                'rose',
                true
            );
        } catch (\Throwable $notifyEx) {
            Log::error("ProcessUploadedThemeJob::failed notification error [{$this->jobId}]: {$notifyEx->getMessage()}");
        }

        Log::error("ProcessUploadedThemeJob [{$this->jobId}] fatal failure: {$exception->getMessage()}");
    }
}
