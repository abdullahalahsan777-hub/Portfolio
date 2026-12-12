<?php

namespace App\Jobs;

use App\Models\SiteSetting;
use App\Services\ThemePackageService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessDeleteThemeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 300;

    public function __construct(
        public string $jobId,
        public string $themeKey,
        public ?int $userId = null
    ) {}

    /**
     * Delete an uploaded theme's files, folders, plugins, seeder, and database records in the background.
     */
    public function handle(ThemePackageService $themeService): void
    {
        $customThemes = SiteSetting::getCustomThemes();
        $themeTitle = $customThemes[$this->themeKey]['name'] ?? Str::headline($this->themeKey);

        SiteSetting::upsertThemeUploadJob($this->jobId, [
            'action' => 'delete',
            'status' => 'processing',
            'stage' => 'Removing theme views, CSS, JS, assets, seeder, plugins, and database records...',
            'started_at' => now()->toDateTimeString(),
        ]);

        try {
            $summary = $themeService->deleteUploadedTheme($this->themeKey, $this->jobId, $this->userId);

            SiteSetting::upsertThemeUploadJob($this->jobId, [
                'action' => 'delete',
                'status' => 'completed',
                'stage' => 'Deleted theme files, folders, plugins, seeder, and database records cleanly.',
                'theme_key' => $this->themeKey,
                'theme_title' => $summary['theme_title'] ?? $themeTitle,
                'deleted_plugins_count' => count($summary['deleted_plugins'] ?? []),
                'deleted_db_rows' => $summary['deleted_db_rows'] ?? 0,
                'error_message' => null,
                'finished_at' => now()->toDateTimeString(),
            ]);

            $themeService->notifyThemeEvent(
                'delete.completed',
                "Theme Removal Completed (4/4): " . ($summary['theme_title'] ?? $themeTitle),
                "Background queue & CLI worker finished deleting '{$this->themeKey}' (" . count($summary['deleted_plugins'] ?? []) . " plugin(s), " . ($summary['deleted_db_rows'] ?? 0) . " DB rows removed).",
                $this->userId,
                [
                    'action' => 'delete',
                    'step' => 4,
                    'total_steps' => 4,
                    'job_id' => $this->jobId,
                    'theme_key' => $this->themeKey,
                    'theme_title' => $summary['theme_title'] ?? $themeTitle,
                    'deleted_plugins' => $summary['deleted_plugins'] ?? [],
                    'deleted_db_rows' => $summary['deleted_db_rows'] ?? 0,
                ],
                'trash',
                'rose',
                true
            );
        } catch (\Throwable $e) {
            SiteSetting::upsertThemeUploadJob($this->jobId, [
                'action' => 'delete',
                'status' => 'failed',
                'stage' => 'Theme deletion failed.',
                'error_message' => Str::limit($e->getMessage(), 500),
                'finished_at' => now()->toDateTimeString(),
            ]);

            $themeService->notifyThemeEvent(
                'delete.failed',
                "Theme Removal Failed: {$themeTitle}",
                Str::limit($e->getMessage(), 220),
                $this->userId,
                [
                    'action' => 'delete',
                    'step' => 'failed',
                    'job_id' => $this->jobId,
                    'theme_key' => $this->themeKey,
                    'theme_title' => $themeTitle,
                ],
                'warning',
                'rose',
                true
            );

            Log::error("ProcessDeleteThemeJob [{$this->jobId}] failed for '{$this->themeKey}': {$e->getMessage()}");
        }
    }
}
