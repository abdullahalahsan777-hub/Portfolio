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
        SiteSetting::upsertThemeUploadJob($this->jobId, [
            'action' => 'upload',
            'status' => 'processing',
            'stage' => 'Analyzing HTML pages, assets, and generating theme seeder...',
            'started_at' => now()->toDateTimeString(),
        ]);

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
                'stage' => 'Installed, seeded into database, and temporary ZIP deleted.',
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
                "Theme Ready (4/4): {$installed['name']}",
                "Uploaded theme '{$installed['theme_key']}' installed with " . count($installed['plugins'] ?? []) . " plugin(s), {$installed['seeder_file']}, and temporary ZIP deleted.",
                $this->userId,
                [
                    'action' => 'upload',
                    'step' => 4,
                    'total_steps' => 4,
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

            $themeTitle = $this->meta['theme_title'] ?? ($this->meta['theme_name'] ?? 'Uploaded Theme');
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
}
