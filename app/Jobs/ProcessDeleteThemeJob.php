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
            'stage' => 'Queue worker started: removing theme views, CSS, JS, assets, seeder, plugins, and database records...',
            'started_at' => now()->toDateTimeString(),
        ]);

        $themeService->notifyThemeEvent(
            'delete.processing',
            "Theme Removal Started (2/5): {$themeTitle}",
            "Background queue worker started cleanup for uploaded theme '{$this->themeKey}'.",
            $this->userId,
            [
                'action' => 'delete',
                'step' => 2,
                'total_steps' => 5,
                'job_id' => $this->jobId,
                'theme_key' => $this->themeKey,
                'theme_title' => $themeTitle,
            ],
            'trash',
            'amber',
            true
        );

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
                "Theme Removal Completed (5/5): " . ($summary['theme_title'] ?? $themeTitle),
                "Background queue & CLI worker finished deleting '{$this->themeKey}' (" . count($summary['deleted_plugins'] ?? []) . " plugin(s), " . ($summary['deleted_db_rows'] ?? 0) . " DB rows removed).",
                $this->userId,
                [
                    'action' => 'delete',
                    'step' => 5,
                    'total_steps' => 5,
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

    /**
     * Handle fatal queue worker timeout or uncaught deletion error so Admins and Superadmins are notified.
     */
    public function failed(\Throwable $exception): void
    {
        $customThemes = SiteSetting::getCustomThemes();
        $themeTitle = (string) ($customThemes[$this->themeKey]['name'] ?? Str::headline($this->themeKey));

        SiteSetting::upsertThemeUploadJob($this->jobId, [
            'action' => 'delete',
            'status' => 'failed',
            'stage' => 'Queue deletion worker terminated unexpectedly.',
            'error_message' => Str::limit($exception->getMessage(), 500),
            'finished_at' => now()->toDateTimeString(),
        ]);

        try {
            app(ThemePackageService::class)->notifyThemeEvent(
                'delete.failed',
                "Theme Removal Worker Crashed: {$themeTitle}",
                Str::limit($exception->getMessage(), 220),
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
        } catch (\Throwable $notifyEx) {
            Log::error("ProcessDeleteThemeJob::failed notification error [{$this->jobId}]: {$notifyEx->getMessage()}");
        }

        Log::error("ProcessDeleteThemeJob [{$this->jobId}] fatal failure for '{$this->themeKey}': {$exception->getMessage()}");
    }
}
