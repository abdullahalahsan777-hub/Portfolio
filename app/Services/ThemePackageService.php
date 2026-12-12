<?php

namespace App\Services;

use App\Jobs\ProcessDeleteThemeJob;
use App\Jobs\ProcessUploadedThemeJob;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Notification;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\ResumeItem;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\ThemeContent;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use ZipArchive;

class ThemePackageService
{
    /**
     * Core built-in plugins in public/assets/plugins/ that uploaded themes must never overwrite or delete.
     */
    private const BUILTIN_PLUGINS = [
        'anime',
        'd3',
        'lightbox3',
        'nicescroll',
    ];

    /**
     * Safe web asset extensions permitted in uploaded theme archives.
     */
    private const SAFE_ASSET_EXTENSIONS = [
        'png', 'jpg', 'jpeg', 'gif', 'webp', 'avif', 'svg', 'ico', 'bmp',
        'woff', 'woff2', 'ttf', 'eot', 'otf',
        'mp4', 'webm', 'ogg', 'mp3', 'wav',
        'json', 'pdf', 'txt', 'xml', 'map',
    ];

    /**
     * Required theme page view targets inside resources/views/frontend/themes/{theme}/.
     */
    private const REQUIRED_PAGE_VIEWS = [
        'index' => 'index.blade.php',
        'about' => 'pages/about.blade.php',
        'portfolio' => 'pages/portfolio.blade.php',
        'gallery' => 'pages/gallery.blade.php',
        'blog' => 'pages/blog.blade.php',
        'blog-detail' => 'pages/blog-detail.blade.php',
        'faq' => 'pages/faq.blade.php',
        'contact' => 'pages/contact.blade.php',
    ];

    /**
     * Stage uploaded ZIP and dispatch background Laravel queue job + detached CLI worker.
     *
     * @param array<string, mixed> $meta
     * @return array<string, mixed>
     */
    public function dispatchBackgroundUpload(UploadedFile $zipFile, array $meta = [], ?int $userId = null): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive extension is required to upload themes.');
        }

        $queueRoot = storage_path('app/queued_themes');
        File::ensureDirectoryExists($queueRoot);

        $jobId = (string) Str::uuid();
        $originalName = $zipFile->getClientOriginalName();
        $queuedZipPath = $queueRoot . DIRECTORY_SEPARATOR . 'upload_' . $jobId . '.zip';
        $zipFile->move($queueRoot, basename($queuedZipPath));

        unset($meta['theme_zip']);
        $meta['original_zip_name'] = $originalName;

        $rawTitle = trim((string) ($meta['theme_title'] ?? ''));
        $rawKey = trim((string) ($meta['theme_name'] ?? ''));
        $displayTitle = $rawTitle !== '' ? $rawTitle : ($rawKey !== '' ? Str::headline($rawKey) : Str::headline(pathinfo($originalName, PATHINFO_FILENAME)));
        $normalizedKey = $this->normalizeThemeKey($rawKey !== '' ? $rawKey : $displayTitle);

        $uploader = $userId ? User::find($userId) : null;
        $uploaderIsSuperAdmin = $uploader instanceof User && $uploader->isSuperAdmin();
        $uploaderRole = $uploader instanceof User ? ($uploaderIsSuperAdmin ? 'superadmin' : ($uploader->role ?? 'user')) : 'user';
        $uploaderName = $uploader?->name ?? 'System';

        $meta['uploaded_by'] = $userId;
        $meta['uploaded_by_name'] = $uploaderName;
        $meta['uploaded_by_role'] = $uploaderRole;
        $meta['uploaded_by_superadmin'] = $uploaderIsSuperAdmin;

        $jobRecord = SiteSetting::upsertThemeUploadJob($jobId, [
            'action' => 'upload',
            'status' => 'queued',
            'stage' => 'Queued in background jobs table & CLI worker...',
            'theme_title' => $displayTitle,
            'theme_key' => $normalizedKey,
            'zip_filename' => $originalName,
            'uploaded_by' => $userId,
            'uploaded_by_name' => $uploaderName,
            'uploaded_by_role' => $uploaderRole,
            'uploaded_by_superadmin' => $uploaderIsSuperAdmin,
            'error_message' => null,
            'created_at' => now()->toDateTimeString(),
        ]);

        $this->notifyThemeEvent(
            'upload.queued',
            "Theme Upload Queued (1/4): {$displayTitle}",
            "{$uploaderName} ({$uploaderRole}) uploaded '{$originalName}' ({$normalizedKey}) for background CLI installation.",
            $userId,
            [
                'action' => 'upload',
                'step' => 1,
                'total_steps' => 4,
                'job_id' => $jobId,
                'theme_key' => $normalizedKey,
                'theme_title' => $displayTitle,
            ],
            'settings',
            'sky',
            true
        );

        ProcessUploadedThemeJob::dispatch($jobId, $queuedZipPath, $meta, $userId);

        $this->launchBackgroundQueueWorker();

        return $jobRecord;
    }

    /**
     * Direct synchronous install helper from an UploadedFile.
     *
     * @param array<string, mixed> $meta
     * @return array<string, mixed>
     */
    public function uploadAndInstall(UploadedFile $zipFile, array $meta = []): array
    {
        $tmpRoot = storage_path('app/tmp_themes');
        File::ensureDirectoryExists($tmpRoot);

        $token = (string) Str::uuid();
        $zipPath = $tmpRoot . DIRECTORY_SEPARATOR . 'upload_' . $token . '.zip';
        $meta['original_zip_name'] = $zipFile->getClientOriginalName();
        $zipFile->move($tmpRoot, basename($zipPath));

        return $this->installFromZipPath($zipPath, $meta, true);
    }

    /**
     * Analyze, scaffold, generate Seeder, seed DB, and install theme from a stored ZIP path.
     * Always deletes the temporary ZIP and extraction directory when done.
     *
     * @param array<string, mixed> $meta
     * @return array<string, mixed>
     */
    public function installFromZipPath(string $zipPath, array $meta = [], bool $deleteSourceZip = true, ?string $jobId = null): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive extension is required to upload themes.');
        }

        if (! File::exists($zipPath)) {
            throw new RuntimeException('Queued theme ZIP archive could not be found.');
        }

        $tmpRoot = storage_path('app/tmp_themes');
        File::ensureDirectoryExists($tmpRoot);
        $extractDir = $tmpRoot . DIRECTORY_SEPARATOR . 'extract_' . ($jobId ?? (string) Str::uuid());

        try {
            $zip = new ZipArchive();
            if ($zip->open($zipPath) !== true) {
                throw new RuntimeException('Unable to open the uploaded ZIP archive. Ensure it is a valid .zip file.');
            }

            File::ensureDirectoryExists($extractDir);
            $this->extractSafely($zip, $extractDir);
            $zip->close();

            $sourceRoot = $this->resolvePackageRoot($extractDir);
            $rawName = trim((string) ($meta['theme_name'] ?? ''));
            if ($rawName === '') {
                $rawName = trim((string) ($meta['theme_title'] ?? ''));
            }
            if ($rawName === '') {
                $rawName = pathinfo((string) ($meta['original_zip_name'] ?? basename($zipPath)), PATHINFO_FILENAME);
            }

            $themeKey = $this->normalizeThemeKey($rawName);
            $this->guardThemeKeyWritable($themeKey);

            $manifest = $this->readManifest($sourceRoot);
            $title = trim((string) ($meta['theme_title'] ?? ($manifest['name'] ?? Str::headline($themeKey))));
            if ($title === '') {
                $title = Str::headline($themeKey);
            }

            $analyzedMeta = $this->analyzeThemeAppearance($sourceRoot, $title, $manifest);
            $accentInput = trim((string) ($meta['accent_color'] ?? ''));
            $accent = $accentInput !== '' ? $this->normalizeHexColor($accentInput) : $analyzedMeta['accent'];
            $descInput = trim((string) ($meta['description'] ?? ''));
            $description = $descInput !== '' ? $descInput : $analyzedMeta['description'];
            $swatches = $analyzedMeta['swatches'];

            $actorUserId = isset($meta['uploaded_by']) && is_numeric($meta['uploaded_by']) ? (int) $meta['uploaded_by'] : null;

            $result = $this->scaffoldThemeFromDirectory($sourceRoot, $themeKey, $title, $accent, $description, $manifest);

            // Analyze all extracted pages, gather documents, create PHP Seeder file, and seed into database
            $documents = $this->analyzeThemeDocuments($sourceRoot, $themeKey, $title, $description, $result['assets'] ?? []);
            if ($descInput === '' && $description === $analyzedMeta['fallback_description']) {
                $richIntro = trim((string) ($documents['theme_contents']['hero_subtitle'] ?? ($documents['theme_contents']['about_description'] ?? '')));
                if ($richIntro !== '') {
                    $description = Str::limit($richIntro, 180);
                }
            }

            if ($jobId) {
                SiteSetting::upsertThemeUploadJob($jobId, [
                    'stage' => 'Extracted views, CSS, JS, and theme plugins. Generating database Seeder...',
                ]);
            }

            $this->notifyThemeEvent(
                'upload.extracted',
                "Theme Files & Plugins Extracted (2/4): {$title}",
                "Scaffolded " . count($result['pages'] ?? []) . " view(s), " . count($result['css_files'] ?? []) . " CSS, " . count($result['js_files'] ?? []) . " JS, and " . count($result['plugins'] ?? []) . " plugin(s) into public/assets/plugins.",
                $actorUserId,
                [
                    'action' => 'upload',
                    'step' => 2,
                    'total_steps' => 4,
                    'job_id' => $jobId,
                    'theme_key' => $themeKey,
                    'theme_title' => $title,
                    'plugins' => $result['plugins'] ?? [],
                ],
                'settings',
                'indigo',
                true
            );

            $seederInfo = $this->generateAndRunThemeSeeder($themeKey, $title, $documents);

            if ($jobId) {
                SiteSetting::upsertThemeUploadJob($jobId, [
                    'stage' => 'Generated seeder and seeded database records. Finalizing registration...',
                ]);
            }

            $this->notifyThemeEvent(
                'upload.seeded',
                "Theme Analyzed & Seeded (3/4): {$title}",
                "Generated {$seederInfo['seeder_file']} and seeded " . array_sum($seederInfo['counts'] ?? []) . " database record(s) for '{$themeKey}'.",
                $actorUserId,
                [
                    'action' => 'upload',
                    'step' => 3,
                    'total_steps' => 4,
                    'job_id' => $jobId,
                    'theme_key' => $themeKey,
                    'theme_title' => $title,
                    'seeder_file' => $seederInfo['seeder_file'],
                    'seeded_summary' => $seederInfo['counts'] ?? [],
                ],
                'settings',
                'purple',
                true
            );

            $uploader = $actorUserId ? User::find($actorUserId) : null;
            $uploaderIsSuperAdmin = (bool) ($meta['uploaded_by_superadmin'] ?? ($uploader instanceof User && $uploader->isSuperAdmin()));
            $uploaderRole = (string) ($meta['uploaded_by_role'] ?? ($uploader instanceof User ? ($uploaderIsSuperAdmin ? 'superadmin' : ($uploader->role ?? 'user')) : 'user'));
            $uploaderName = (string) ($meta['uploaded_by_name'] ?? ($uploader?->name ?? 'System'));

            SiteSetting::registerCustomTheme($themeKey, [
                'name' => $title,
                'short' => Str::limit($title, 18, ''),
                'color' => $accent,
                'accent' => $accent,
                'active_bg' => '#0f172a',
                'desc_class' => 'text-slate-400',
                'label_class' => 'text-sky-300',
                'badge' => 'bg-sky-500/20 text-sky-300 border-sky-500/30',
                'border' => 'border-sky-500',
                'description' => e($description),
                'swatches' => $swatches,
                'palette_name' => $analyzedMeta['palette_name'],
                'icon' => 'sparkles',
                'is_custom' => true,
                'uploaded_by' => $actorUserId,
                'uploaded_by_name' => $uploaderName,
                'uploaded_by_role' => $uploaderRole,
                'uploaded_by_superadmin' => $uploaderIsSuperAdmin,
                'css_files' => $result['css_files'],
                'js_files' => $result['js_files'],
                'plugins' => $result['plugins'],
                'created_plugins' => $result['created_plugins'],
                'plugin_css_files' => $result['plugin_css_files'],
                'plugin_js_files' => $result['plugin_js_files'],
                'pages' => $result['pages'],
                'seeder_file' => $seederInfo['seeder_file'],
                'seeder_class' => $seederInfo['seeder_class'],
                'seeded_summary' => $seederInfo['counts'],
                'uploaded_at' => now()->toDateTimeString(),
            ]);

            return $result + [
                'theme_key' => $themeKey,
                'name' => $title,
                'accent' => $accent,
                'seeder_file' => $seederInfo['seeder_file'],
                'seeder_class' => $seederInfo['seeder_class'],
                'seeded_summary' => $seederInfo['counts'],
            ];
        } finally {
            if ($deleteSourceZip && File::exists($zipPath)) {
                File::delete($zipPath);
            }
            if (File::isDirectory($extractDir)) {
                File::deleteDirectory($extractDir);
            }
        }
    }

    /**
     * Export any theme (default or uploaded) organized into folders (.zip).
     */
    public function exportThemeZip(string $themeKey): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive extension is required to download themes.');
        }

        $themes = SiteSetting::getAvailableThemes();
        if (! isset($themes[$themeKey])) {
            throw new RuntimeException("Theme '{$themeKey}' was not found.");
        }

        $viewDir = resource_path("views/frontend/themes/{$themeKey}");
        if (! File::isDirectory($viewDir)) {
            throw new RuntimeException("Theme view directory does not exist for '{$themeKey}'.");
        }

        $tmpRoot = storage_path('app/tmp_themes');
        File::ensureDirectoryExists($tmpRoot);
        $zipPath = $tmpRoot . DIRECTORY_SEPARATOR . "{$themeKey}_" . Str::random(8) . '.zip';

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Failed to create export ZIP archive.');
        }

        try {
            $viewFiles = [];
            foreach (File::allFiles($viewDir) as $file) {
                $relPath = str_replace('\\', '/', $file->getRelativePathname());
                $zip->addFile($file->getRealPath(), "views/frontend/themes/{$themeKey}/{$relPath}");
                $viewFiles[] = $relPath;
            }

            $cssFiles = $this->addThemeAssetSourcesToZip(
                $zip,
                resource_path("css/frontend/{$themeKey}.css"),
                resource_path("css/frontend/{$themeKey}"),
                "css/frontend/{$themeKey}.css",
                "css/frontend/{$themeKey}",
                resource_path('css/frontend/frontend.css')
            );

            $jsFiles = $this->addThemeAssetSourcesToZip(
                $zip,
                resource_path("js/frontend/{$themeKey}.js"),
                resource_path("js/frontend/{$themeKey}"),
                "js/frontend/{$themeKey}.js",
                "js/frontend/{$themeKey}",
                resource_path('js/frontend/frontend.js')
            );

            $assetFiles = [];
            $publicThemeImages = public_path("images/themes/{$themeKey}");
            if (File::isDirectory($publicThemeImages)) {
                foreach (File::allFiles($publicThemeImages) as $file) {
                    $relPath = str_replace('\\', '/', $file->getRelativePathname());
                    $zip->addFile($file->getRealPath(), "assets/images/themes/{$themeKey}/{$relPath}");
                    $assetFiles[] = "assets/images/themes/{$themeKey}/{$relPath}";
                }
            }

            $publicUploadedDir = public_path("themes/{$themeKey}/assets");
            if (File::isDirectory($publicUploadedDir)) {
                foreach (File::allFiles($publicUploadedDir) as $file) {
                    $relPath = str_replace('\\', '/', $file->getRelativePathname());
                    $zip->addFile($file->getRealPath(), "assets/{$relPath}");
                    $assetFiles[] = "assets/{$relPath}";
                }
            }

            // Include theme-owned plugins under plugins/{plugin_name}/...
            $meta = $themes[$themeKey];
            $pluginNames = is_array($meta['plugins'] ?? null) ? $meta['plugins'] : [];
            $exportedPluginFiles = [];
            foreach ($pluginNames as $pluginName) {
                $pluginName = trim((string) $pluginName);
                if ($pluginName === '') {
                    continue;
                }
                $pluginDir = public_path("assets/plugins/{$pluginName}");
                if (! File::isDirectory($pluginDir)) {
                    continue;
                }
                foreach (File::allFiles($pluginDir) as $pFile) {
                    $relPath = str_replace('\\', '/', $pFile->getRelativePathname());
                    $zipPathEntry = "plugins/{$pluginName}/{$relPath}";
                    $zip->addFile($pFile->getRealPath(), $zipPathEntry);
                    $exportedPluginFiles[] = $zipPathEntry;
                }
            }

            // Include generated database seeder if present for this theme
            $seederRel = $meta['seeder_file'] ?? null;
            if (is_string($seederRel) && File::exists(base_path($seederRel))) {
                $zip->addFile(base_path($seederRel), 'seeders/' . basename($seederRel));
            }

            $manifestPayload = json_encode([
                'key' => $themeKey,
                'name' => $meta['name'] ?? $themeKey,
                'short' => $meta['short'] ?? $themeKey,
                'accent' => $meta['color'] ?? '#00e5ff',
                'description' => strip_tags((string) ($meta['description'] ?? '')),
                'is_custom' => ! SiteSetting::isDefaultTheme($themeKey),
                'views' => $viewFiles,
                'css_files' => $cssFiles,
                'js_files' => $jsFiles,
                'assets' => $assetFiles,
                'plugins' => $pluginNames,
                'plugin_files' => $exportedPluginFiles,
                'seeder_file' => $seederRel,
                'exported_at' => now()->toIso8601String(),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

            $zip->addFromString('theme.json', (string) $manifestPayload);
        } finally {
            $zip->close();
        }

        return $zipPath;
    }

    /**
     * Check whether an uploaded theme is owned/uploaded by a Super Admin.
     */
    public function isUploadedBySuperAdmin(string $themeKey): bool
    {
        $customThemes = SiteSetting::getCustomThemes();
        $meta = $customThemes[$themeKey] ?? null;
        if (! is_array($meta)) {
            return false;
        }

        if (! empty($meta['uploaded_by_superadmin']) || ($meta['uploaded_by_role'] ?? null) === 'superadmin') {
            return true;
        }

        if (! empty($meta['uploaded_by'])) {
            $owner = User::find((int) $meta['uploaded_by']);
            return $owner instanceof User && $owner->isSuperAdmin();
        }

        return false;
    }

    /**
     * Determine whether a user is authorized to delete an uploaded theme.
     * Built-in default themes cannot be deleted; Superadmin-uploaded themes require Superadmin.
     */
    public function canDeleteTheme(string $themeKey, ?User $user): bool
    {
        if (SiteSetting::isDefaultTheme($themeKey) || ! $user instanceof User) {
            return false;
        }

        if ($this->isUploadedBySuperAdmin($themeKey)) {
            return $user->isSuperAdmin();
        }

        return true;
    }

    /**
     * Notify Superadmins and Admins on every theme lifecycle stage.
     *
     * @param array<string, mixed> $extraData
     */
    public function notifyThemeEvent(
        string $event,
        string $title,
        string $message,
        ?int $actorUserId = null,
        array $extraData = [],
        string $icon = 'settings',
        string $color = 'sky',
        bool $sync = false
    ): void {
        $actor = $actorUserId ? User::find($actorUserId) : null;
        $recipientAdminIds = User::query()
            ->where(function ($q) {
                $q->whereIn('role', ['superadmin', 'admin'])
                    ->orWhere('id', 1);
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        $actionUrl = null;
        try {
            $actionUrl = route('admin.settings.theme');
        } catch (\Throwable) {
            $actionUrl = '/admin/settings/theme';
        }

        $payload = [
            'user_id' => $actorUserId,
            'type' => 'settings',
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'icon' => $icon,
            'color' => $color,
            'data' => array_merge($extraData, [
                'module' => 'theme',
                'event' => $event,
                'actor_id' => $actorUserId,
                'actor_name' => $actor?->name ?? 'System',
                'actor_role' => $actor instanceof User ? ($actor->isSuperAdmin() ? 'superadmin' : ($actor->role ?? 'user')) : 'system',
                'notify_roles' => ['superadmin', 'admin'],
                'notified_admin_ids' => $recipientAdminIds,
            ]),
        ];

        if ($sync) {
            Notification::recordSync($payload);
        } else {
            Notification::record($payload);
        }
    }

    /**
     * Dispatch uploaded theme deletion onto the background queue + detached CLI worker.
     *
     * @return array<string, mixed>
     */
    public function dispatchBackgroundDelete(string $themeKey, ?int $userId = null): array
    {
        if (SiteSetting::isDefaultTheme($themeKey)) {
            throw new RuntimeException('Built-in default themes cannot be deleted.');
        }

        $customThemes = SiteSetting::getCustomThemes();
        if (! isset($customThemes[$themeKey])) {
            throw new RuntimeException("Uploaded theme '{$themeKey}' does not exist.");
        }

        $actor = $userId ? User::find($userId) : null;
        if ($this->isUploadedBySuperAdmin($themeKey) && (! $actor instanceof User || ! $actor->isSuperAdmin())) {
            throw new RuntimeException('Only a Super Admin can delete themes uploaded by a Super Admin.');
        }

        foreach (SiteSetting::getThemeUploadJobs() as $existingJob) {
            if (
                ($existingJob['action'] ?? 'upload') === 'delete'
                && ($existingJob['theme_key'] ?? '') === $themeKey
                && in_array($existingJob['status'] ?? '', ['queued', 'processing'], true)
            ) {
                return $existingJob;
            }
        }

        $jobId = (string) Str::uuid();
        $themeTitle = (string) ($customThemes[$themeKey]['name'] ?? Str::headline($themeKey));
        $actorName = $actor?->name ?? 'System';
        $actorRole = $actor instanceof User ? ($actor->isSuperAdmin() ? 'superadmin' : ($actor->role ?? 'user')) : 'user';

        $jobRecord = SiteSetting::upsertThemeUploadJob($jobId, [
            'action' => 'delete',
            'status' => 'queued',
            'stage' => 'Queued theme removal in background jobs table & CLI worker...',
            'theme_title' => $themeTitle,
            'theme_key' => $themeKey,
            'zip_filename' => $themeKey,
            'requested_by' => $userId,
            'requested_by_name' => $actorName,
            'requested_by_role' => $actorRole,
            'error_message' => null,
            'created_at' => now()->toDateTimeString(),
        ]);

        $this->notifyThemeEvent(
            'delete.queued',
            "Theme Removal Queued (1/4): {$themeTitle}",
            "{$actorName} ({$actorRole}) queued background deletion for uploaded theme '{$themeKey}'.",
            $userId,
            [
                'action' => 'delete',
                'step' => 1,
                'total_steps' => 4,
                'job_id' => $jobId,
                'theme_key' => $themeKey,
                'theme_title' => $themeTitle,
            ],
            'trash',
            'amber',
            true
        );

        ProcessDeleteThemeJob::dispatch($jobId, $themeKey, $userId);

        $this->launchBackgroundQueueWorker();

        return $jobRecord;
    }

    /**
     * Delete a custom uploaded theme, its views, CSS, JS, public assets, plugins, generated seeder, and DB rows.
     *
     * @return array<string, mixed>
     */
    public function deleteUploadedTheme(string $themeKey, ?string $jobId = null, ?int $actorUserId = null): array
    {
        if (SiteSetting::isDefaultTheme($themeKey)) {
            throw new RuntimeException('Built-in default themes cannot be deleted.');
        }

        $customThemes = SiteSetting::getCustomThemes();
        if (! isset($customThemes[$themeKey])) {
            throw new RuntimeException("Uploaded theme '{$themeKey}' does not exist.");
        }

        $actor = $actorUserId ? User::find($actorUserId) : null;
        if ($actorUserId !== null && $this->isUploadedBySuperAdmin($themeKey) && (! $actor instanceof User || ! $actor->isSuperAdmin())) {
            throw new RuntimeException('Only a Super Admin can delete themes uploaded by a Super Admin.');
        }

        $themeMeta = $customThemes[$themeKey];
        $themeTitle = (string) ($themeMeta['name'] ?? Str::headline($themeKey));

        foreach ([
            resource_path("views/frontend/themes/{$themeKey}"),
            resource_path("css/frontend/{$themeKey}"),
            resource_path("js/frontend/{$themeKey}"),
            public_path("themes/{$themeKey}"),
            public_path("images/themes/{$themeKey}"),
        ] as $dirPath) {
            if (File::isDirectory($dirPath)) {
                File::deleteDirectory($dirPath);
            }
        }

        foreach ([
            resource_path("css/frontend/{$themeKey}.css"),
            resource_path("js/frontend/{$themeKey}.js"),
        ] as $filePath) {
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $seederCandidates = array_unique(array_filter([
            ! empty($themeMeta['seeder_file']) ? base_path((string) $themeMeta['seeder_file']) : null,
            database_path('seeders/' . Str::studly($themeKey) . 'ThemeSeeder.php'),
        ]));
        foreach ($seederCandidates as $seederPath) {
            if (File::exists($seederPath)) {
                File::delete($seederPath);
            }
        }

        // Remove theme-owned plugin directories in public/assets/plugins/{plugin_name}
        // while keeping built-in core plugins and plugins still referenced by other uploaded themes.
        $remainingPlugins = [];
        foreach ($customThemes as $otherKey => $otherMeta) {
            if ($otherKey === $themeKey) {
                continue;
            }
            foreach ((array) ($otherMeta['plugins'] ?? []) as $otherPlugin) {
                $remainingPlugins[strtolower((string) $otherPlugin)] = true;
            }
        }

        $deletedPlugins = [];
        $themeOwnedPlugins = array_unique(array_merge(
            (array) ($themeMeta['created_plugins'] ?? []),
            (array) ($themeMeta['plugins'] ?? [])
        ));
        foreach ($themeOwnedPlugins as $pluginName) {
            $pluginName = trim((string) $pluginName);
            $lowerPlugin = strtolower($pluginName);
            if ($pluginName === '' || in_array($lowerPlugin, self::BUILTIN_PLUGINS, true) || isset($remainingPlugins[$lowerPlugin])) {
                continue;
            }

            $pluginDir = public_path("assets/plugins/{$pluginName}");
            if (File::isDirectory($pluginDir)) {
                File::deleteDirectory($pluginDir);
                $deletedPlugins[] = $pluginName;
            }
        }

        try {
            Artisan::call('view:clear');
        } catch (\Throwable) {
        }

        if ($jobId) {
            SiteSetting::upsertThemeUploadJob($jobId, [
                'stage' => 'Removed theme folders, CSS, JS, seeder, and plugins. Cleaning database...',
            ]);
        }

        $this->notifyThemeEvent(
            'delete.files_removed',
            "Theme Files & Plugins Removed (2/4): {$themeTitle}",
            "Removed views, CSS/JS, public assets, seeder, and " . count($deletedPlugins) . " plugin folder(s) for '{$themeKey}'.",
            $actorUserId,
            [
                'action' => 'delete',
                'step' => 2,
                'total_steps' => 4,
                'job_id' => $jobId,
                'theme_key' => $themeKey,
                'theme_title' => $themeTitle,
                'deleted_plugins' => $deletedPlugins,
            ],
            'trash',
            'amber',
            true
        );

        // Remove theme-scoped database rows created by its seeder
        $deletedDbRows = 0;
        foreach ([
            ThemeContent::class,
            Slider::class,
            Service::class,
            Project::class,
            Gallery::class,
            Skill::class,
            ResumeItem::class,
            PricingPlan::class,
            Testimonial::class,
            BlogPost::class,
            Faq::class,
        ] as $modelClass) {
            $deletedDbRows += (int) $modelClass::where('theme', $themeKey)->delete();
        }

        SiteSetting::unregisterCustomTheme($themeKey);

        if (SiteSetting::getActiveTheme() === $themeKey) {
            SiteSetting::set('active_theme', 'developer', 'theme');
        }
        if (session('user_theme') === $themeKey) {
            session(['user_theme' => SiteSetting::getActiveTheme()]);
        }

        if ($jobId) {
            SiteSetting::upsertThemeUploadJob($jobId, [
                'stage' => 'Database rows cleaned and theme unregistered.',
            ]);
        }

        $this->notifyThemeEvent(
            'delete.database_cleaned',
            "Theme Database Cleaned (3/4): {$themeTitle}",
            "Deleted {$deletedDbRows} seeded database record(s) and unregistered '{$themeKey}' from Theme Settings.",
            $actorUserId,
            [
                'action' => 'delete',
                'step' => 3,
                'total_steps' => 4,
                'job_id' => $jobId,
                'theme_key' => $themeKey,
                'theme_title' => $themeTitle,
                'deleted_db_rows' => $deletedDbRows,
            ],
            'trash',
            'rose',
            true
        );

        return [
            'theme_key' => $themeKey,
            'theme_title' => $themeTitle,
            'deleted_plugins' => $deletedPlugins,
            'deleted_db_rows' => $deletedDbRows,
        ];
    }

    /**
     * Spawn a non-blocking detached CLI background queue worker when using async queue drivers.
     */
    private function launchBackgroundQueueWorker(): void
    {
        if (config('queue.default') === 'sync' || app()->runningUnitTests()) {
            return;
        }

        $phpBin = PHP_BINARY;
        if (! str_contains(strtolower(basename($phpBin)), 'php')) {
            $phpBin = file_exists('C:\\xampp\\php\\php.exe') ? 'C:\\xampp\\php\\php.exe' : 'php';
        }

        $artisan = base_path('artisan');
        $cmd = escapeshellarg($phpBin) . ' ' . escapeshellarg($artisan) . ' queue:work --stop-when-empty --tries=1 --timeout=300';

        if (PHP_OS_FAMILY === 'Windows') {
            $handle = @popen('start "" /B ' . $cmd . ' > NUL 2>&1', 'r');
            if (is_resource($handle)) {
                pclose($handle);
            }
        } else {
            @exec($cmd . ' > /dev/null 2>&1 &');
        }
    }

    /**
     * Parse every uploaded page (HTML/Blade) with DOMDocument/XPath to extract structured DB records.
     *
     * @param array<int,string> $copiedAssets
     * @return array<string, mixed>
     */
    private function analyzeThemeDocuments(
        string $sourceRoot,
        string $themeKey,
        string $title,
        string $description,
        array $copiedAssets
    ): array {
        $documents = [
            'theme_contents' => [],
            'sliders' => [],
            'services' => [],
            'projects' => [],
            'galleries' => [],
            'skills' => [],
            'resume_items' => [],
            'testimonials' => [],
            'blog_posts' => [],
            'faqs' => [],
        ];

        $allFiles = File::allFiles($sourceRoot);
        $pageSources = [];
        foreach ($allFiles as $file) {
            $ext = strtolower($file->getExtension());
            $rel = str_replace('\\', '/', $file->getRelativePathname());
            if (in_array($ext, ['html', 'htm'], true) || str_ends_with(strtolower($rel), '.blade.php')) {
                $targetView = $this->mapHtmlFilenameToTargetView($rel);
                $pageSlug = $targetView === 'index.blade.php'
                    ? 'home'
                    : pathinfo(str_replace('.blade.php', '', $targetView), PATHINFO_FILENAME);
                $pageSources[$pageSlug] = File::get($file->getRealPath());
            }
        }

        foreach ($pageSources as $pageSlug => $rawMarkup) {
            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $rawMarkup, LIBXML_NOWARNING | LIBXML_NOERROR);
            libxml_clear_errors();
            $xpath = new DOMXPath($dom);

            $contentPage = match ($pageSlug) {
                'portfolio' => 'project',
                'blog-detail' => 'blog',
                default => $pageSlug,
            };

            $docTitle = $this->firstNodeText($xpath, '//title');
            $h1 = $this->firstNodeText($xpath, '//h1');
            $firstP = $this->firstNodeText($xpath, '//main//p | //section//p | //p');
            $firstImg = $this->resolveAssetPathFromSrc($this->firstNodeAttr($xpath, '//main//img | //section//img | //img', 'src'), $themeKey, $copiedAssets);
            $email = $this->extractMailto($xpath);
            $phone = $this->extractTel($xpath);

            if ($pageSlug === 'home') {
                $ctaText = $this->firstNodeText($xpath, '//main//a | //section//a');
                $ctaHref = $this->firstNodeAttr($xpath, '//main//a | //section//a', 'href') ?: '#contact';
                $footerCopy = $this->firstNodeText($xpath, '//footer//p | //footer');

                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'hero', 'site_title', $docTitle ?: $title);
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'hero', 'site_logo_text', $title);
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'hero', 'hero_tag', Str::upper($title));
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'hero', 'hero_title_line1', $h1 ?: $title);
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'hero', 'hero_subtitle', $firstP ?: $description, 'textarea');
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'hero', 'hero_cta_text', $ctaText ?: 'Explore Portfolio');
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'hero', 'hero_cta_url', $ctaHref);
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'about', 'about_heading', $this->firstNodeText($xpath, '//h2') ?: $title);
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'about', 'about_description', $firstP ?: $description, 'textarea');
                if ($firstImg) {
                    $this->pushThemeContent($documents['theme_contents'], $themeKey, 'home', 'hero', 'hero_image', $firstImg, 'image');
                }
                if ($footerCopy) {
                    $this->pushThemeContent($documents['theme_contents'], $themeKey, 'general', 'footer', 'copyright_text', Str::limit($footerCopy, 200));
                }

                $documents['sliders'][] = [
                    'theme' => $themeKey,
                    'tag' => Str::limit($title, 100),
                    'title_line1' => Str::limit($h1 ?: $title, 200),
                    'title_line2' => Str::limit($this->firstNodeText($xpath, '//h2') ?: 'Creative Studio', 200),
                    'subtitle' => Str::limit($firstP ?: $description, 220),
                    'description' => $firstP ?: $description,
                    'cta_text' => Str::limit($ctaText ?: 'Contact Me', 80),
                    'cta_url' => $ctaHref ?: '#contact',
                    'image' => $firstImg,
                    'is_active' => true,
                    'sort_order' => 1,
                ];
            } else {
                $this->pushThemeContent($documents['theme_contents'], $themeKey, $contentPage, 'hero', "{$contentPage}_hero_title", $h1 ?: Str::headline($pageSlug));
                $this->pushThemeContent($documents['theme_contents'], $themeKey, $contentPage, 'hero', "{$contentPage}_hero_description", $firstP ?: $description, 'textarea');
            }

            if ($email) {
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'contact', 'contact', 'contact_email', $email);
            }
            if ($phone) {
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'contact', 'contact', 'contact_phone', $phone);
            }

            $this->extractStructuredModuleDocuments($xpath, $pageSlug, $themeKey, $copiedAssets, $documents);
        }

        // Convert uploaded public images into Gallery records if gallery page didn't enumerate specific cards
        if (empty($documents['galleries']) && ! empty($copiedAssets)) {
            $order = 1;
            foreach ($copiedAssets as $assetRel) {
                if (preg_match('/\.(png|jpe?g|webp|gif|svg)$/i', $assetRel) && $order <= 8) {
                    $label = Str::headline(pathinfo($assetRel, PATHINFO_FILENAME));
                    $documents['galleries'][] = [
                        'title' => $label ?: "{$title} Visual {$order}",
                        'category' => 'Theme Assets',
                        'image_url' => "themes/{$themeKey}/assets/{$assetRel}",
                        'theme' => $themeKey,
                        'is_featured' => $order <= 4,
                        'is_active' => true,
                        'sort_order' => $order++,
                    ];
                }
            }
        }

        return $documents;
    }

    /**
     * Extract domain-specific records (services, projects, galleries, skills, FAQs, blog posts, testimonials, resume) from HTML sections.
     *
     * @param array<int,string> $copiedAssets
     * @param array<string, mixed> $documents
     */
    private function extractStructuredModuleDocuments(
        DOMXPath $xpath,
        string $pageSlug,
        string $themeKey,
        array $copiedAssets,
        array &$documents
    ): void {
        // FAQ accordions or question/answer headings
        if ($pageSlug === 'faq') {
            $idx = count($documents['faqs']) + 1;
            foreach ($xpath->query('//details') ?: [] as $detail) {
                $q = trim($xpath->evaluate('string(.//summary)', $detail));
                $a = trim($xpath->evaluate('string(.//p)', $detail));
                if ($q !== '') {
                    $documents['faqs'][] = [
                        'question' => Str::limit($q, 240),
                        'answer' => $a !== '' ? $a : $q,
                        'category' => 'General',
                        'theme' => $themeKey,
                        'sort_order' => $idx++,
                        'is_published' => true,
                    ];
                }
            }
        }

        // Blog articles
        if ($pageSlug === 'blog' || $pageSlug === 'blog-detail') {
            $idx = count($documents['blog_posts']) + 1;
            $articleNodes = $xpath->query('//article | //main//section[.//h2 or .//h3]');
            foreach ($articleNodes ?: [] as $node) {
                $bTitle = trim($xpath->evaluate('string(.//h2 | .//h3 | .//h1)', $node));
                $bExcerpt = trim($xpath->evaluate('string(.//p)', $node));
                $bImg = $this->resolveAssetPathFromSrc($this->firstChildAttr($xpath, $node, './/img', 'src'), $themeKey, $copiedAssets);
                if ($bTitle !== '') {
                    $documents['blog_posts'][] = [
                        'title' => Str::limit($bTitle, 180),
                        'slug' => Str::slug("{$themeKey}-{$bTitle}-{$idx}"),
                        'category' => 'Editorial',
                        'date' => date('Y-m-d'),
                        'read_time' => '4 min read',
                        'author' => 'Portfolio Author',
                        'image' => $bImg,
                        'excerpt' => Str::limit($bExcerpt !== '' ? $bExcerpt : $bTitle, 450),
                        'content' => '<p>' . e($bExcerpt !== '' ? $bExcerpt : $bTitle) . '</p>',
                        'theme' => $themeKey,
                        'sort_order' => $idx++,
                        'is_published' => true,
                    ];
                }
            }
        }

        // Projects / Works
        if ($pageSlug === 'portfolio' || $pageSlug === 'home') {
            $idx = count($documents['projects']) + 1;
            $projNodes = $xpath->query('//section[contains(translate(@id,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"portfolio") or contains(translate(@id,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"work") or contains(translate(@id,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"project")]//div[.//h3 or .//h4] | //section[contains(translate(@class,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"portfolio") or contains(translate(@class,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"project")]//article');
            if ($pageSlug === 'portfolio' && (! $projNodes || $projNodes->length === 0)) {
                $projNodes = $xpath->query('//main//article | //main//div[contains(@class,"card") or contains(@class,"project")]');
            }
            foreach ($projNodes ?: [] as $node) {
                $pTitle = trim($xpath->evaluate('string(.//h3 | .//h4 | .//h2)', $node));
                $pDesc = trim($xpath->evaluate('string(.//p)', $node));
                $pImg = $this->resolveAssetPathFromSrc($this->firstChildAttr($xpath, $node, './/img', 'src'), $themeKey, $copiedAssets);
                if ($pTitle !== '' && ! collect($documents['projects'])->contains('title', $pTitle)) {
                    $documents['projects'][] = [
                        'title' => Str::limit($pTitle, 140),
                        'category' => 'Portfolio Work',
                        'subtitle' => Str::headline($themeKey),
                        'description' => $pDesc !== '' ? $pDesc : $pTitle,
                        'image_url' => $pImg,
                        'tags' => Str::headline($themeKey),
                        'theme' => $themeKey,
                        'is_featured' => true,
                        'sort_order' => $idx++,
                    ];
                }
            }
        }

        // Services
        if (in_array($pageSlug, ['services', 'service', 'home', 'about'], true)) {
            $idx = count($documents['services']) + 1;
            $srvNodes = $xpath->query('//section[contains(translate(@id,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"service") or contains(translate(@class,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"service")]//div[.//h3 or .//h4]');
            if (in_array($pageSlug, ['services', 'service'], true) && (! $srvNodes || $srvNodes->length === 0)) {
                $srvNodes = $xpath->query('//main//section//div[.//h2 or .//h3 or .//h4] | //section[.//h2 or .//h3]');
            }
            foreach ($srvNodes ?: [] as $node) {
                $sTitle = trim($xpath->evaluate('string(.//h3 | .//h4 | .//h2)', $node));
                $sDesc = trim($xpath->evaluate('string(.//p)', $node));
                if ($sTitle !== '' && ! collect($documents['services'])->contains('title', $sTitle)) {
                    $documents['services'][] = [
                        'title' => Str::limit($sTitle, 140),
                        'description' => $sDesc !== '' ? $sDesc : $sTitle,
                        'icon' => 'sparkles',
                        'category' => 'Theme Services',
                        'theme' => $themeKey,
                        'sort_order' => $idx++,
                    ];
                }
            }
        }

        // About: skills & resume entries
        if ($pageSlug === 'about') {
            $skillIdx = count($documents['skills']) + 1;
            foreach ($xpath->query('//section[contains(translate(@id,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"skill")]//li | //section[contains(translate(@id,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"skill")]//h4') ?: [] as $sNode) {
                $skillName = trim($sNode->textContent);
                if ($skillName !== '' && strlen($skillName) <= 80 && ! collect($documents['skills'])->contains('name', $skillName)) {
                    $documents['skills'][] = [
                        'name' => $skillName,
                        'category' => 'Core Skills',
                        'percentage' => 90,
                        'theme' => $themeKey,
                        'sort_order' => $skillIdx++,
                    ];
                }
            }

            $resIdx = count($documents['resume_items']) + 1;
            foreach ($xpath->query('//section[contains(translate(@id,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"experience") or contains(translate(@id,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz"),"resume")]//div[.//h3 or .//h4]') ?: [] as $rNode) {
                $rTitle = trim($xpath->evaluate('string(.//h3 | .//h4)', $rNode));
                $rDesc = trim($xpath->evaluate('string(.//p)', $rNode));
                if ($rTitle !== '' && ! collect($documents['resume_items'])->contains('title', $rTitle)) {
                    $documents['resume_items'][] = [
                        'type' => 'experience',
                        'title' => Str::limit($rTitle, 140),
                        'company' => Str::headline($themeKey),
                        'period' => date('Y'),
                        'description' => $rDesc,
                        'theme' => $themeKey,
                        'sort_order' => $resIdx++,
                    ];
                }
            }
        }
    }

    /**
     * Generate a clean Laravel Seeder class under database/seeders/{ClassName}.php and execute it immediately.
     *
     * @param array<string, mixed> $documents
     * @return array{seeder_class:string,seeder_file:string,counts:array<string,int>}
     */
    private function generateAndRunThemeSeeder(string $themeKey, string $title, array $documents): array
    {
        $studly = Str::studly($themeKey);
        if (! str_ends_with($studly, 'Theme')) {
            $studly .= 'Theme';
        }
        $seederClass = $studly . 'Seeder';
        $seederRelPath = "database/seeders/{$seederClass}.php";
        $seederAbsPath = base_path($seederRelPath);

        $exportArray = static fn (array $data): string => var_export($data, true);

        $themeContentsPhp = $exportArray($documents['theme_contents']);
        $slidersPhp = $exportArray($documents['sliders']);
        $servicesPhp = $exportArray($documents['services']);
        $projectsPhp = $exportArray($documents['projects']);
        $galleriesPhp = $exportArray($documents['galleries']);
        $skillsPhp = $exportArray($documents['skills']);
        $resumeItemsPhp = $exportArray($documents['resume_items']);
        $testimonialsPhp = $exportArray($documents['testimonials']);
        $blogPostsPhp = $exportArray($documents['blog_posts']);
        $faqsPhp = $exportArray($documents['faqs']);

        $phpSource = <<<PHP
<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Project;
use App\Models\ResumeItem;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\ThemeContent;
use Illuminate\Database\Seeder;

/**
 * Auto-generated Theme Database Seeder for '{$title}' ({$themeKey}).
 */
class {$seederClass} extends Seeder
{
    public function run(): void
    {
        \$theme = '{$themeKey}';

        foreach ({$themeContentsPhp} as \$item) {
            ThemeContent::updateOrCreate(
                ['theme' => \$theme, 'page' => \$item['page'], 'key' => \$item['key']],
                ['value' => \$item['value'], 'section' => \$item['section'], 'type' => \$item['type']]
            );
        }

        foreach ({$slidersPhp} as \$slide) {
            Slider::updateOrCreate(
                ['theme' => \$theme, 'title_line1' => \$slide['title_line1']],
                \$slide
            );
        }

        foreach ({$servicesPhp} as \$service) {
            Service::updateOrCreate(
                ['theme' => \$theme, 'title' => \$service['title']],
                \$service
            );
        }

        foreach ({$projectsPhp} as \$project) {
            Project::updateOrCreate(
                ['theme' => \$theme, 'title' => \$project['title']],
                \$project
            );
        }

        foreach ({$galleriesPhp} as \$gallery) {
            Gallery::updateOrCreate(
                ['theme' => \$theme, 'image_url' => \$gallery['image_url']],
                \$gallery
            );
        }

        foreach ({$skillsPhp} as \$skill) {
            Skill::updateOrCreate(
                ['theme' => \$theme, 'name' => \$skill['name']],
                \$skill
            );
        }

        foreach ({$resumeItemsPhp} as \$resume) {
            ResumeItem::updateOrCreate(
                ['theme' => \$theme, 'type' => \$resume['type'], 'title' => \$resume['title']],
                \$resume
            );
        }

        foreach ({$testimonialsPhp} as \$testimonial) {
            Testimonial::updateOrCreate(
                ['theme' => \$theme, 'client_name' => \$testimonial['client_name']],
                \$testimonial
            );
        }

        foreach ({$blogPostsPhp} as \$post) {
            BlogPost::updateOrCreate(
                ['slug' => \$post['slug']],
                \$post
            );
        }

        foreach ({$faqsPhp} as \$faq) {
            Faq::updateOrCreate(
                ['theme' => \$theme, 'question' => \$faq['question']],
                \$faq
            );
        }
    }
}
PHP;

        File::ensureDirectoryExists(dirname($seederAbsPath));
        File::put($seederAbsPath, $phpSource . "\n");

        require_once $seederAbsPath;
        $fqcn = "Database\\Seeders\\{$seederClass}";
        if (class_exists($fqcn)) {
            (new $fqcn())->run();
        }

        $counts = [];
        foreach ($documents as $bucket => $rows) {
            if (! empty($rows)) {
                $counts[$bucket] = count($rows);
            }
        }

        return [
            'seeder_class' => $seederClass,
            'seeder_file' => $seederRelPath,
            'counts' => $counts,
        ];
    }

    /**
     * @param array<int, array<string, string>> $bucket
     */
    private function pushThemeContent(array &$bucket, string $themeKey, string $page, string $section, string $key, string $value, string $type = 'text'): void
    {
        $clean = trim(preg_replace('/\s+/', ' ', $value) ?? '');
        if ($clean === '') {
            return;
        }

        foreach ($bucket as $idx => $existing) {
            if ($existing['page'] === $page && $existing['key'] === $key) {
                $bucket[$idx]['value'] = $clean;
                return;
            }
        }

        $bucket[] = [
            'theme' => $themeKey,
            'page' => $page,
            'section' => $section,
            'key' => $key,
            'value' => $clean,
            'type' => $type,
        ];
    }

    private function firstNodeText(DOMXPath $xpath, string $query): string
    {
        $nodes = $xpath->query($query);
        if (! $nodes || $nodes->length === 0) {
            return '';
        }

        return trim(preg_replace('/\s+/', ' ', (string) $nodes->item(0)?->textContent) ?? '');
    }

    private function firstNodeAttr(DOMXPath $xpath, string $query, string $attr): string
    {
        $nodes = $xpath->query($query);
        if (! $nodes || $nodes->length === 0) {
            return '';
        }

        $node = $nodes->item(0);
        return ($node instanceof \DOMElement) ? trim($node->getAttribute($attr)) : '';
    }

    private function firstChildAttr(DOMXPath $xpath, \DOMNode $context, string $query, string $attr): string
    {
        $nodes = $xpath->query($query, $context);
        if (! $nodes || $nodes->length === 0) {
            return '';
        }

        $node = $nodes->item(0);
        return ($node instanceof \DOMElement) ? trim($node->getAttribute($attr)) : '';
    }

    private function extractMailto(DOMXPath $xpath): string
    {
        $nodes = $xpath->query('//a[starts-with(@href, "mailto:")]');
        if (! $nodes || $nodes->length === 0) {
            return '';
        }
        $node = $nodes->item(0);
        $href = ($node instanceof \DOMElement) ? $node->getAttribute('href') : '';
        return trim(str_ireplace('mailto:', '', strtok($href, '?') ?: ''));
    }

    private function extractTel(DOMXPath $xpath): string
    {
        $nodes = $xpath->query('//a[starts-with(@href, "tel:")]');
        if (! $nodes || $nodes->length === 0) {
            return '';
        }
        $node = $nodes->item(0);
        $href = ($node instanceof \DOMElement) ? $node->getAttribute('href') : '';
        return trim(str_ireplace('tel:', '', $href));
    }

    /**
     * @param array<int,string> $copiedAssets
     */
    private function resolveAssetPathFromSrc(string $src, string $themeKey, array $copiedAssets): ?string
    {
        $src = trim($src);
        if ($src === '' || str_starts_with($src, 'data:')) {
            return null;
        }
        if (str_starts_with($src, 'http://') || str_starts_with($src, 'https://')) {
            return $src;
        }

        $clean = preg_replace('#^(\.\./|\./|/)+#', '', strtok($src, '?#') ?: $src) ?? $src;
        $clean = $this->stripLeadingDirectoryPrefix($clean, ['assets/']);
        if (in_array($clean, $copiedAssets, true)) {
            return "themes/{$themeKey}/assets/{$clean}";
        }

        return null;
    }

    /**
     * Extract ZIP entries safely, blocking directory traversal (Zip Slip) and system junk.
     */
    private function extractSafely(ZipArchive $zip, string $destination): void
    {
        $realDest = realpath($destination);
        if ($realDest === false) {
            throw new RuntimeException('Invalid temporary extraction path.');
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entryName = $zip->getNameIndex($i);
            if ($entryName === false) {
                continue;
            }

            $normalized = ltrim(str_replace('\\', '/', $entryName), '/');

            if (
                $normalized === '' ||
                str_contains($normalized, '../') ||
                str_contains($normalized, '..\\') ||
                str_starts_with($normalized, '__MACOSX/') ||
                basename($normalized) === '.DS_Store'
            ) {
                continue;
            }

            $targetPath = $realDest . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);

            if (str_ends_with($normalized, '/')) {
                File::ensureDirectoryExists($targetPath);
                continue;
            }

            File::ensureDirectoryExists(dirname($targetPath));
            $parentReal = realpath(dirname($targetPath));
            if ($parentReal === false || ! str_starts_with($parentReal, $realDest)) {
                throw new RuntimeException("Blocked unsafe path in archive: {$entryName}");
            }

            $stream = $zip->getStream($entryName);
            if ($stream === false) {
                continue;
            }

            $contents = stream_get_contents($stream);
            fclose($stream);

            if ($contents !== false) {
                file_put_contents($targetPath, $contents);
            }
        }
    }

    private function resolvePackageRoot(string $extractDir): string
    {
        $items = array_values(array_filter(scandir($extractDir) ?: [], fn ($i) => ! in_array($i, ['.', '..', '__MACOSX', '.DS_Store'], true)));
        if (count($items) === 1) {
            $candidate = $extractDir . DIRECTORY_SEPARATOR . $items[0];
            if (is_dir($candidate)) {
                return $candidate;
            }
        }

        return $extractDir;
    }

    /**
     * Analyze extracted files and build views, CSS, JS, and public assets cleanly.
     *
     * @return array{css_files:array<int,string>,js_files:array<int,string>,pages:array<int,string>,assets:array<int,string>}
     */
    private function scaffoldThemeFromDirectory(
        string $sourceRoot,
        string $themeKey,
        string $title,
        string $accent,
        string $description,
        array $manifest
    ): array {
        $viewBase = resource_path("views/frontend/themes/{$themeKey}");
        $cssSourceDir = resource_path("css/frontend/{$themeKey}");
        $jsSourceDir = resource_path("js/frontend/{$themeKey}");
        $publicCssDir = public_path("themes/{$themeKey}/css");
        $publicJsDir = public_path("themes/{$themeKey}/js");
        $publicAssetDir = public_path("themes/{$themeKey}/assets");

        foreach ([$viewBase, "{$viewBase}/pages", "{$viewBase}/partials", $cssSourceDir, $jsSourceDir, $publicCssDir, $publicJsDir, $publicAssetDir] as $dir) {
            File::ensureDirectoryExists($dir);
        }

        $allFiles = File::allFiles($sourceRoot);
        $bladeFiles = [];
        $htmlFiles = [];
        $cssFiles = [];
        $jsFiles = [];
        $copiedAssets = [];
        $installedPlugins = [];
        $createdPlugins = [];
        $pluginCssFiles = [];
        $pluginJsFiles = [];
        $cdnLinks = [];

        foreach ($allFiles as $file) {
            $rel = str_replace('\\', '/', $file->getRelativePathname());
            $lowerRel = strtolower($rel);
            $ext = strtolower($file->getExtension());

            if ($rel === 'theme.json') {
                continue;
            }

            if (str_ends_with($lowerRel, '.blade.php')) {
                $bladeFiles[$rel] = $file->getRealPath();
                continue;
            }

            if (in_array($ext, ['html', 'htm'], true)) {
                $htmlFiles[$rel] = $file->getRealPath();
                continue;
            }

            // Detect theme-bundled plugins (plugins/, assets/plugins/, vendor/, assets/vendor/, libs/, assets/libs/)
            $pluginMatch = $this->detectPluginPath($rel);
            if ($pluginMatch !== null) {
                $isAllowedPluginFile = in_array($ext, ['css', 'js', 'mjs'], true)
                    || in_array($ext, self::SAFE_ASSET_EXTENSIONS, true);

                if (! $isAllowedPluginFile) {
                    continue;
                }

                [$pluginName, $relWithinPlugin] = $pluginMatch;
                $installedPlugins[] = $pluginName;
                $pluginDir = public_path("assets/plugins/{$pluginName}");
                $publicPluginAsset = "assets/plugins/{$pluginName}/{$relWithinPlugin}";

                if (! in_array(strtolower($pluginName), self::BUILTIN_PLUGINS, true)) {
                    $existedBefore = File::isDirectory($pluginDir);
                    $destPluginFile = $pluginDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relWithinPlugin);
                    File::ensureDirectoryExists(dirname($destPluginFile));
                    File::copy($file->getRealPath(), $destPluginFile);
                    if (! $existedBefore) {
                        $createdPlugins[] = $pluginName;
                    }
                }

                if ($ext === 'css') {
                    $pluginCssFiles[] = $publicPluginAsset;
                } elseif (in_array($ext, ['js', 'mjs'], true)) {
                    $pluginJsFiles[] = $publicPluginAsset;
                }
                continue;
            }

            if ($ext === 'css') {
                $cleanCssRel = $this->stripLeadingDirectoryPrefix($rel, ['css/frontend/', 'css/']);
                $rawCss = File::get($file->getRealPath());
                $rewrittenCss = $this->rewriteCssUrls($rawCss, $themeKey);

                $destSource = $cssSourceDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanCssRel);
                $destPublic = $publicCssDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanCssRel);
                File::ensureDirectoryExists(dirname($destSource));
                File::ensureDirectoryExists(dirname($destPublic));

                File::put($destSource, $rewrittenCss);
                File::put($destPublic, $rewrittenCss);
                $cssFiles[] = "themes/{$themeKey}/css/{$cleanCssRel}";
                continue;
            }

            if ($ext === 'js') {
                $cleanJsRel = $this->stripLeadingDirectoryPrefix($rel, ['js/frontend/', 'js/']);
                $rawJs = File::get($file->getRealPath());

                $destSource = $jsSourceDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanJsRel);
                $destPublic = $publicJsDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanJsRel);
                File::ensureDirectoryExists(dirname($destSource));
                File::ensureDirectoryExists(dirname($destPublic));

                File::put($destSource, $rawJs);
                File::put($destPublic, $rawJs);
                $jsFiles[] = "themes/{$themeKey}/js/{$cleanJsRel}";
                continue;
            }

            if (in_array($ext, self::SAFE_ASSET_EXTENSIONS, true)) {
                $cleanAssetRel = $this->stripLeadingDirectoryPrefix($rel, ['assets/images/themes/', 'assets/']);
                $destAsset = $publicAssetDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanAssetRel);
                File::ensureDirectoryExists(dirname($destAsset));
                File::copy($file->getRealPath(), $destAsset);
                $copiedAssets[] = $cleanAssetRel;
            }
        }

        $baseThemeCss = $this->buildThemeEntryCss($themeKey, $accent);
        File::put(resource_path("css/frontend/{$themeKey}.css"), $baseThemeCss);
        File::put("{$publicCssDir}/{$themeKey}_theme_base.css", $baseThemeCss);
        array_unshift($cssFiles, "themes/{$themeKey}/css/{$themeKey}_theme_base.css");

        $baseThemeJs = "// Custom theme runtime bootstrap for {$themeKey}\nwindow.__PORTFOLIO_THEME__ = '{$themeKey}';\n";
        File::put(resource_path("js/frontend/{$themeKey}.js"), $baseThemeJs);
        if (empty($jsFiles)) {
            File::put("{$publicJsDir}/{$themeKey}.js", $baseThemeJs);
            $jsFiles[] = "themes/{$themeKey}/js/{$themeKey}.js";
        }

        $createdPages = [];
        $cdnScripts = [];
        $inlineHeadCss = '';
        if (! empty($bladeFiles)) {
            $createdPages = $this->importBladeTemplates($bladeFiles, $viewBase, $themeKey, $manifest);
        } elseif (! empty($htmlFiles)) {
            [$createdPages, $cdnLinks, $cdnScripts, $inlineHeadCss] = $this->importHtmlTemplates($htmlFiles, $viewBase, $themeKey, $title, $cssFiles);
        } else {
            throw new RuntimeException('No HTML or Blade template files were found inside the uploaded ZIP archive.');
        }

        if ($inlineHeadCss !== '') {
            $headCssName = "{$themeKey}_inline_head.css";
            $rewrittenHeadCss = $this->rewriteCssUrls($inlineHeadCss, $themeKey);
            File::put($cssSourceDir . DIRECTORY_SEPARATOR . $headCssName, $rewrittenHeadCss);
            File::put($publicCssDir . DIRECTORY_SEPARATOR . $headCssName, $rewrittenHeadCss);
            $cssFiles[] = "themes/{$themeKey}/css/{$headCssName}";
        }

        $this->ensureAllRequiredThemeViewsExist($viewBase, $themeKey, $title, $accent, $description, $cdnLinks, $cdnScripts);

        $allViews = [];
        foreach (File::allFiles($viewBase) as $vFile) {
            $allViews[] = str_replace('\\', '/', $vFile->getRelativePathname());
        }

        $installedPlugins = array_values(array_unique($installedPlugins));
        $createdPlugins = array_values(array_unique($createdPlugins));
        $pluginCssFiles = array_values(array_unique($pluginCssFiles));
        $pluginJsFiles = $this->sortPluginScriptOrder(array_values(array_unique($pluginJsFiles)));
        sort($installedPlugins);
        sort($createdPlugins);
        sort($pluginCssFiles);

        if (! empty($installedPlugins)) {
            File::put(
                public_path("themes/{$themeKey}/plugins.json"),
                (string) json_encode([
                    'plugins' => $installedPlugins,
                    'plugin_css_files' => $pluginCssFiles,
                    'plugin_js_files' => $pluginJsFiles,
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
            );
        }

        return [
            'css_files' => array_values(array_unique($cssFiles)),
            'js_files' => array_values(array_unique($jsFiles)),
            'plugins' => $installedPlugins,
            'created_plugins' => $createdPlugins,
            'plugin_css_files' => $pluginCssFiles,
            'plugin_js_files' => $pluginJsFiles,
            'pages' => array_values(array_unique(array_merge($createdPages, $allViews))),
            'assets' => $copiedAssets,
        ];
    }

    /**
     * @param array<string,string> $bladeFiles
     * @return array<int,string>
     */
    private function importBladeTemplates(array $bladeFiles, string $viewBase, string $themeKey, array $manifest): array
    {
        $sourceThemeKey = is_string($manifest['key'] ?? null) ? $manifest['key'] : null;
        $imported = [];

        foreach ($bladeFiles as $relPath => $absPath) {
            $targetRel = $this->stripLeadingDirectoryPrefix($relPath, ['views/frontend/themes/']);
            if ($sourceThemeKey && str_starts_with($targetRel, $sourceThemeKey . '/')) {
                $targetRel = substr($targetRel, strlen($sourceThemeKey) + 1);
            } elseif (preg_match('#^[a-z0-9_]+/(index\.blade\.php|pages/|partials/)#i', $targetRel)) {
                $targetRel = preg_replace('#^[a-z0-9_]+/#i', '', $targetRel) ?? $targetRel;
            }

            $content = $this->sanitizeBladeMarkup(File::get($absPath));
            if ($sourceThemeKey && $sourceThemeKey !== $themeKey) {
                $content = str_replace(
                    ["frontend.themes.{$sourceThemeKey}", "images/themes/{$sourceThemeKey}", "themes/{$sourceThemeKey}"],
                    ["frontend.themes.{$themeKey}", "themes/{$themeKey}/assets/images/themes/{$sourceThemeKey}", "themes/{$themeKey}"],
                    $content
                );
            }

            $destPath = $viewBase . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $targetRel);
            File::ensureDirectoryExists(dirname($destPath));
            File::put($destPath, $content);
            $imported[] = $targetRel;
        }

        return $imported;
    }

    /**
     * @param array<string,string> $htmlFiles
     * @param array<int,string> $localCssFiles
     * @return array{0:array<int,string>,1:array<int,string>,2:array<int,string>,3:string}
     */
    private function importHtmlTemplates(array $htmlFiles, string $viewBase, string $themeKey, string $title, array $localCssFiles = []): array
    {
        $imported = [];
        $cdnLinks = [];
        $cdnScripts = [];
        $headCssChunks = [];
        $combinedMarkupForIcons = '';

        uksort($htmlFiles, function ($a, $b) {
            $aIsRootIndex = preg_match('#^(index|home)\.(html|htm)$#i', ltrim(str_replace('\\', '/', $a), '/')) ? 0 : 1;
            $bIsRootIndex = preg_match('#^(index|home)\.(html|htm)$#i', ltrim(str_replace('\\', '/', $b), '/')) ? 0 : 1;
            return $aIsRootIndex <=> $bIsRootIndex;
        });

        $headerExtracted = false;
        $footerExtracted = false;

        foreach ($htmlFiles as $relPath => $absPath) {
            $rawHtml = File::get($absPath);
            $combinedMarkupForIcons .= "\n" . $rawHtml;
            $cdnLinks = array_values(array_unique(array_merge($cdnLinks, $this->extractExternalStylesheets($rawHtml))));
            $cdnScripts = array_values(array_unique(array_merge($cdnScripts, $this->extractExternalScripts($rawHtml))));

            $inlineHeadCss = $this->extractHeadInlineStyles($rawHtml);
            if ($inlineHeadCss !== '') {
                $headCssChunks[] = $inlineHeadCss;
            }

            $targetView = $this->mapHtmlFilenameToTargetView($relPath);

            $bodyHtml = $rawHtml;
            if (preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $rawHtml, $bodyMatch)) {
                $bodyHtml = $bodyMatch[1];
            }

            $bodyHtml = $this->stripRawPhpTags($bodyHtml);
            // Strip local CSS/JS and duplicate jQuery CDNs; all scripts/styles are loaded deterministically in frontend layout
            $bodyHtml = preg_replace('#<script\b[^>]*\bsrc=["\'](?:https?:)?//[^"\']*jquery(?:\.min|\.slim(?:\.min)?)?\.js(?:\?[^"\']*)?["\'][^>]*>\s*</script>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('#<script\b[^>]*\bsrc=["\'](?!(?:https?:)?//|https?://)[^"\']+\.m?js(?:\?[^"\']*)?["\'][^>]*>\s*</script>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('#<script\b[^>]*\bsrc=["\'](?:https?:)?//[^"\']+["\'][^>]*>\s*</script>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('#<link\b[^>]*\brel=["\']stylesheet["\'][^>]*\bhref=["\'][^"\']+["\'][^>]*>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('#<link\b[^>]*\bhref=["\'][^"\']+["\'][^>]*\brel=["\']stylesheet["\'][^>]*>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = $this->rewriteHtmlAssetAndRouteLinks($bodyHtml, $themeKey);

            if ($targetView === 'index.blade.php') {
                if (! $headerExtracted) {
                    $headerMatch = null;
                    if (preg_match('/(<header\b[^>]*>.*?<\/header>)/is', $bodyHtml, $hMatch) && stripos($hMatch[1], '<a') !== false) {
                        $headerMatch = $hMatch[1];
                    } elseif (preg_match('/(<nav\b[^>]*>.*?<\/nav>)/is', $bodyHtml, $nMatch)) {
                        $headerMatch = $nMatch[1];
                    } elseif (preg_match('/(<header\b[^>]*>.*?<\/header>)/is', $bodyHtml, $hFallbackMatch)) {
                        $headerMatch = $hFallbackMatch[1];
                    }

                    if ($headerMatch !== null) {
                        $partialHeader = $this->rewriteHeaderAnchorLinksForAllRoutes($headerMatch);
                        File::put("{$viewBase}/partials/header.blade.php", trim($partialHeader) . "\n");
                        $bodyHtml = str_replace($headerMatch, "@include('frontend.themes.{$themeKey}.partials.header')", $bodyHtml);
                        $headerExtracted = true;
                    }
                }
                if (! $footerExtracted && preg_match('/(<footer\b[^>]*>.*?<\/footer>)/is', $bodyHtml, $fMatch)) {
                    File::put("{$viewBase}/partials/footer.blade.php", trim($fMatch[1]) . "\n");
                    $bodyHtml = str_replace($fMatch[1], "@include('frontend.themes.{$themeKey}.partials.footer')", $bodyHtml);
                    $footerExtracted = true;
                }
            } else {
                if ($headerExtracted) {
                    if (preg_match('/<header\b[^>]*>.*?<\/header>/is', $bodyHtml, $hInner)) {
                        $bodyHtml = str_replace($hInner[0], "@include('frontend.themes.{$themeKey}.partials.header')", $bodyHtml);
                    } elseif (preg_match('/<nav\b[^>]*class=["\'][^"\']*navbar[^"\']*["\'][^>]*>.*?<\/nav>/is', $bodyHtml, $nInner)) {
                        $bodyHtml = str_replace($nInner[0], "@include('frontend.themes.{$themeKey}.partials.header')", $bodyHtml);
                    }
                }
                if ($footerExtracted && preg_match('/<footer\b[^>]*>.*?<\/footer>/is', $bodyHtml, $fInner)) {
                    $bodyHtml = str_replace($fInner[0], "@include('frontend.themes.{$themeKey}.partials.footer')", $bodyHtml);
                }
            }

            $wrappedBlade = $this->wrapWithFrontendLayout($bodyHtml, $themeKey, ! str_contains($bodyHtml, 'partials.header'), ! str_contains($bodyHtml, 'partials.footer'));
            $destPath = $viewBase . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $targetView);
            File::ensureDirectoryExists(dirname($destPath));
            File::put($destPath, $wrappedBlade);
            $imported[] = $targetView;
        }

        $cdnLinks = $this->detectMissingIconCdns($combinedMarkupForIcons, $localCssFiles, $cdnLinks);
        $mergedHeadCss = trim(implode("\n\n", array_unique($headCssChunks)));

        return [$imported, $cdnLinks, $cdnScripts, $mergedHeadCss];
    }

    private function mapHtmlFilenameToTargetView(string $relPath): string
    {
        $cleanRel = trim(str_replace('\\', '/', $relPath), '/');
        $filename = strtolower(pathinfo($cleanRel, PATHINFO_FILENAME));
        $dirSlug = strtolower(trim(str_replace([' ', '_'], '-', basename(dirname($cleanRel))), './-'));

        if ($filename === 'index' && $dirSlug !== '') {
            $normalized = $dirSlug;
        } else {
            $normalized = str_replace([' ', '_'], '-', $filename);
        }

        if (in_array($normalized, ['index', 'home', 'main', 'landing'], true)) {
            return 'index.blade.php';
        }
        if (str_contains($normalized, 'blog-detail') || str_contains($normalized, 'blog-single') || str_contains($normalized, 'post-detail') || str_contains($normalized, 'single-post') || str_contains($normalized, 'article')) {
            return 'pages/blog-detail.blade.php';
        }
        if (str_contains($normalized, 'about')) {
            return 'pages/about.blade.php';
        }
        if (str_contains($normalized, 'portfolio') || str_contains($normalized, 'work') || str_contains($normalized, 'project')) {
            return 'pages/portfolio.blade.php';
        }
        if (str_contains($normalized, 'gallery') || str_contains($normalized, 'showcase')) {
            return 'pages/gallery.blade.php';
        }
        if (str_contains($normalized, 'blog') || str_contains($normalized, 'news') || str_contains($normalized, 'journal')) {
            return 'pages/blog.blade.php';
        }
        if (str_contains($normalized, 'faq')) {
            return 'pages/faq.blade.php';
        }
        if (str_contains($normalized, 'contact')) {
            return 'pages/contact.blade.php';
        }

        $safeSlug = Str::slug($filename);
        if ($safeSlug === '') {
            $safeSlug = 'page-' . substr(md5($relPath), 0, 6);
        }

        return "pages/{$safeSlug}.blade.php";
    }

    /**
     * @param array<int,string> $cdnLinks
     * @param array<int,string> $cdnScripts
     */
    private function ensureAllRequiredThemeViewsExist(
        string $viewBase,
        string $themeKey,
        string $title,
        string $accent,
        string $description,
        array $cdnLinks,
        array $cdnScripts = []
    ): void {
        if (! File::exists("{$viewBase}/partials/header.blade.php")) {
            File::put("{$viewBase}/partials/header.blade.php", $this->defaultHeaderPartial($themeKey, $title));
        }
        if (! File::exists("{$viewBase}/partials/footer.blade.php")) {
            File::put("{$viewBase}/partials/footer.blade.php", $this->defaultFooterPartial($themeKey, $title));
        }

        if (! empty($cdnLinks)) {
            $cdnFile = public_path("themes/{$themeKey}/css/external-links.json");
            File::put($cdnFile, (string) json_encode(array_values(array_unique($cdnLinks)), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        if (! empty($cdnScripts)) {
            $cdnJsFile = public_path("themes/{$themeKey}/js/external-scripts.json");
            File::put($cdnJsFile, (string) json_encode(array_values(array_unique($cdnScripts)), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        foreach (self::REQUIRED_PAGE_VIEWS as $pageSlug => $relViewPath) {
            $fullPath = $viewBase . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relViewPath);
            if (! File::exists($fullPath)) {
                File::ensureDirectoryExists(dirname($fullPath));
                File::put($fullPath, $this->generateDynamicFallbackPageView($themeKey, $pageSlug, $title, $accent, $description));
            }
        }
    }

    private function wrapWithFrontendLayout(string $bodyHtml, string $themeKey, bool $prependHeader, bool $appendFooter): string
    {
        $headerInclude = $prependHeader ? "@include('frontend.themes.{$themeKey}.partials.header')\n" : '';
        $footerInclude = $appendFooter ? "\n@include('frontend.themes.{$themeKey}.partials.footer')" : '';

        return "@extends('frontend.layouts.frontend')\n\n@section('content')\n<div class=\"custom-uploaded-theme min-h-screen\">\n{$headerInclude}{$bodyHtml}{$footerInclude}\n</div>\n@endsection\n";
    }

    /**
     * Extract external CDN stylesheets regardless of attribute ordering in <link> tags.
     *
     * @return array<int,string>
     */
    private function extractExternalStylesheets(string $html): array
    {
        $links = [];
        if (! preg_match_all('/<link\b[^>]*>/i', $html, $tagMatches)) {
            return $links;
        }

        foreach ($tagMatches[0] as $tag) {
            if (! preg_match('/\brel\s*=\s*["\'][^"\']*\bstylesheet\b[^"\']*["\']/i', $tag)) {
                continue;
            }
            if (preg_match('/\bhref\s*=\s*["\']((?:https?:)?\/\/[^"\']+)["\']/i', $tag, $hrefMatch)) {
                $url = trim($hrefMatch[1]);
                if (str_starts_with($url, '//')) {
                    $url = 'https:' . $url;
                }
                $links[] = $url;
            }
        }

        return array_values(array_unique($links));
    }

    /**
     * Extract external CDN scripts while skipping duplicate jQuery script tags.
     *
     * @return array<int,string>
     */
    private function extractExternalScripts(string $html): array
    {
        $scripts = [];
        if (! preg_match_all('/<script\b[^>]*\bsrc\s*=\s*["\']((?:https?:)?\/\/[^"\']+)["\'][^>]*>/i', $html, $matches)) {
            return $scripts;
        }

        foreach ($matches[1] as $rawUrl) {
            $url = trim($rawUrl);
            if ($url === '') {
                continue;
            }
            if (str_starts_with($url, '//')) {
                $url = 'https:' . $url;
            }
            // Skip duplicate jQuery loads so frontend.blade.php's jQuery 3.7.1 & plugin bindings remain intact
            if (preg_match('/jquery(?:\.min|\.slim(?:\.min)?)?\.js(?:\?|$)/i', $url)) {
                continue;
            }
            $scripts[] = $url;
        }

        return array_values(array_unique($scripts));
    }

    /**
     * Collect inline <style> blocks defined inside HTML <head>.
     */
    private function extractHeadInlineStyles(string $html): string
    {
        if (! preg_match('/<head\b[^>]*>(.*?)<\/head>/is', $html, $headMatch)) {
            return '';
        }

        if (! preg_match_all('/<style\b[^>]*>(.*?)<\/style>/is', $headMatch[1], $styleMatches)) {
            return '';
        }

        $chunks = [];
        foreach ($styleMatches[1] as $css) {
            $trimmed = trim($css);
            if ($trimmed !== '') {
                $chunks[] = $trimmed;
            }
        }

        return implode("\n\n", $chunks);
    }

    /**
     * Ensure icon CDN libraries (FontAwesome, Bootstrap Icons, Boxicons, RemixIcon, Material Icons)
     * referenced by uploaded templates are loaded when omitted or loaded under alternate attributes.
     *
     * @param array<int,string> $localCssFiles
     * @param array<int,string> $cdnLinks
     * @return array<int,string>
     */
    private function detectMissingIconCdns(string $html, array $localCssFiles, array $cdnLinks): array
    {
        $joinedCdn = strtolower(implode(' ', $cdnLinks));
        $joinedLocalCss = strtolower(implode(' ', $localCssFiles));
        $allStyles = $joinedCdn . ' ' . $joinedLocalCss;

        if (
            preg_match('/\b(?:fa-(?:solid|regular|brands|light|thin|duotone)|(?:fas|far|fab)\s+fa-)/i', $html)
            && ! str_contains($allStyles, 'font-awesome')
            && ! str_contains($allStyles, 'fontawesome')
        ) {
            $cdnLinks[] = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css';
        }

        if (
            preg_match('/\bbi\s+bi-|\bbi-[a-z0-9-]+/i', $html)
            && ! str_contains($allStyles, 'bootstrap-icons')
        ) {
            $cdnLinks[] = 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css';
        }

        if (
            preg_match('/\bbx\s+bx-|\bbx[ls]?-[a-z0-9-]+/i', $html)
            && ! str_contains($allStyles, 'boxicons')
        ) {
            $cdnLinks[] = 'https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css';
        }

        if (
            preg_match('/\bri-[a-z0-9-]+/i', $html)
            && ! str_contains($allStyles, 'remixicon')
        ) {
            $cdnLinks[] = 'https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css';
        }

        if (
            preg_match('/\bmaterial-(?:icons|symbols)\b/i', $html)
            && ! str_contains($allStyles, 'material')
        ) {
            $cdnLinks[] = 'https://fonts.googleapis.com/icon?family=Material+Icons';
        }

        return array_values(array_unique($cdnLinks));
    }

    private function rewriteCssUrls(string $css, string $themeKey): string
    {
        return preg_replace_callback('/url\(\s*["\']?([^"\')]+)["\']?\s*\)/i', function (array $m) use ($themeKey) {
            $url = trim($m[1]);
            if (
                $url === '' ||
                str_starts_with($url, 'data:') ||
                str_starts_with($url, 'http://') ||
                str_starts_with($url, 'https://') ||
                str_starts_with($url, '//')
            ) {
                return $m[0];
            }

            $clean = preg_replace('#^(\.\./|\./|/)+#', '', $url) ?? $url;
            $pluginMatch = $this->detectPluginPath($clean);
            if ($pluginMatch !== null) {
                [$pluginName, $relWithinPlugin] = $pluginMatch;
                return "url('/assets/plugins/{$pluginName}/{$relWithinPlugin}')";
            }

            $clean = $this->stripLeadingDirectoryPrefix($clean, ['assets/']);

            return "url('/themes/{$themeKey}/assets/{$clean}')";
        }, $css) ?? $css;
    }

    private function rewriteHtmlAssetAndRouteLinks(string $html, string $themeKey): string
    {
        $routeMap = [
            'index' => "{{ route('home') }}",
            'home' => "{{ route('home') }}",
            'about' => "{{ route('about') }}",
            'portfolio' => "{{ route('portfolio') }}",
            'works' => "{{ route('portfolio') }}",
            'projects' => "{{ route('portfolio') }}",
            'gallery' => "{{ route('gallery') }}",
            'blog' => "{{ route('blog') }}",
            'blog-detail' => "{{ url('/blog') }}",
            'blog_detail' => "{{ url('/blog') }}",
            'faq' => "{{ route('faq') }}",
            'contact' => "{{ route('contact') }}",
        ];

        $html = preg_replace_callback('/\b((?:xlink:)?href)=(["\'])([^"\']+)\2/i', function (array $m) use ($routeMap, $themeKey) {
            $attr = $m[1];
            $quote = $m[2];
            $href = trim($m[3]);

            if (
                $href === '' ||
                str_starts_with($href, '#') ||
                str_starts_with($href, 'mailto:') ||
                str_starts_with($href, 'tel:') ||
                str_starts_with($href, 'javascript:') ||
                str_starts_with($href, 'http') ||
                str_starts_with($href, '//') ||
                str_contains($href, '{{')
            ) {
                return $m[0];
            }

            [$rawPath, $fragment] = array_pad(explode('#', $href, 2), 2, null);
            $pathOnly = strtok($rawPath, '?') ?: $rawPath;
            $cleanPath = trim(preg_replace('#^(\.\./|\./|/)+#', '', $pathOnly) ?? $pathOnly, '/');

            // Handle asset/SVG sprite links (e.g. icons.svg#arrow or assets/favicon.png)
            if (preg_match('/\.(svg|png|jpe?g|webp|ico|pdf|json|woff2?|ttf|eot)$/i', $cleanPath)) {
                $pluginMatch = $this->detectPluginPath($cleanPath);
                if ($pluginMatch !== null) {
                    [$pluginName, $relWithinPlugin] = $pluginMatch;
                    $resolved = "{{ asset('assets/plugins/{$pluginName}/{$relWithinPlugin}') }}" . ($fragment !== null ? "#{$fragment}" : '');
                    return $attr . '=' . $quote . $resolved . $quote;
                }

                $assetClean = $this->stripLeadingDirectoryPrefix($cleanPath, ['assets/']);
                $resolved = "{{ asset('themes/{$themeKey}/assets/{$assetClean}') }}" . ($fragment !== null ? "#{$fragment}" : '');
                return $attr . '=' . $quote . $resolved . $quote;
            }

            if ($cleanPath === '' || $cleanPath === 'index.html' || $cleanPath === 'index.htm') {
                return $attr . '=' . $quote . "{{ route('home') }}" . ($fragment !== null ? "#{$fragment}" : '') . $quote;
            }

            $baseName = strtolower(pathinfo($cleanPath, PATHINFO_FILENAME));
            if ($baseName === 'index' && str_contains($cleanPath, '/')) {
                $baseName = strtolower(basename(dirname($cleanPath)));
            }
            $normalizedKey = str_replace('_', '-', $baseName);

            if (isset($routeMap[$normalizedKey])) {
                return $attr . '=' . $quote . $routeMap[$normalizedKey] . ($fragment !== null ? "#{$fragment}" : '') . $quote;
            }
            if (isset($routeMap[$baseName])) {
                return $attr . '=' . $quote . $routeMap[$baseName] . ($fragment !== null ? "#{$fragment}" : '') . $quote;
            }

            return $m[0];
        }, $html) ?? $html;

        $html = preg_replace_callback('/\b(src|poster|data-src|data-background|data)=(["\'])([^"\']+)\2/i', function (array $m) use ($themeKey) {
            $attr = $m[1];
            $quote = $m[2];
            $val = trim($m[3]);

            if (
                $val === '' ||
                str_starts_with($val, 'data:') ||
                str_starts_with($val, 'http://') ||
                str_starts_with($val, 'https://') ||
                str_starts_with($val, '//') ||
                str_contains($val, '{{')
            ) {
                return $m[0];
            }

            $clean = preg_replace('#^(\.\./|\./|/)+#', '', $val) ?? $val;
            $pluginMatch = $this->detectPluginPath($clean);
            if ($pluginMatch !== null) {
                [$pluginName, $relWithinPlugin] = $pluginMatch;
                return $attr . '=' . $quote . "{{ asset('assets/plugins/{$pluginName}/{$relWithinPlugin}') }}" . $quote;
            }

            $clean = $this->stripLeadingDirectoryPrefix($clean, ['assets/']);

            return $attr . '=' . $quote . "{{ asset('themes/{$themeKey}/assets/{$clean}') }}" . $quote;
        }, $html) ?? $html;

        // Rewrite srcset responsive image URLs cleanly
        $html = preg_replace_callback('/\bsrcset=(["\'])([^"\']+)\1/i', function (array $m) use ($themeKey) {
            $quote = $m[1];
            $parts = array_filter(array_map('trim', explode(',', $m[2])));
            $rewrittenParts = [];
            foreach ($parts as $part) {
                $tokens = preg_split('/\s+/', $part, 2);
                $url = $tokens[0] ?? '';
                $descriptor = isset($tokens[1]) ? ' ' . $tokens[1] : '';
                if ($url === '' || str_starts_with($url, 'http') || str_starts_with($url, '//') || str_starts_with($url, 'data:') || str_contains($url, '{{')) {
                    $rewrittenParts[] = $part;
                    continue;
                }
                $clean = preg_replace('#^(\.\./|\./|/)+#', '', $url) ?? $url;
                $clean = $this->stripLeadingDirectoryPrefix($clean, ['assets/']);
                $rewrittenParts[] = "{{ asset('themes/{$themeKey}/assets/{$clean}') }}{$descriptor}";
            }

            return 'srcset=' . $quote . implode(', ', $rewrittenParts) . $quote;
        }, $html) ?? $html;

        // Rewrite inline CSS url(...) inside style="..." attributes
        $html = preg_replace_callback('/\bstyle=(["\'])(.*?)\1/is', function (array $m) use ($themeKey) {
            $quote = $m[1];
            $style = $this->rewriteCssUrls($m[2], $themeKey);
            return 'style=' . $quote . $style . $quote;
        }, $html) ?? $html;

        return $html;
    }

    private function rewriteHeaderAnchorLinksForAllRoutes(string $headerHtml): string
    {
        return preg_replace_callback('/<a\b([^>]*?)\bhref=(["\'])#([a-z0-9_-]+)\2([^>]*)>/i', function (array $m) {
            $fullAttr = $m[0];
            if (stripos($fullAttr, 'data-bs-') !== false || stripos($fullAttr, 'data-toggle') !== false) {
                return $fullAttr;
            }
            $quote = $m[2];
            $target = $m[3];
            return '<a' . $m[1] . 'href=' . $quote . "{{ request()->routeIs('home') ? '#{$target}' : route('home') . '#{$target}' }}" . $quote . $m[4] . '>';
        }, $headerHtml) ?? $headerHtml;
    }

    private function buildThemeEntryCss(string $themeKey, string $accent): string
    {
        return <<<CSS
/* Uploaded Portfolio Theme: {$themeKey} */
.theme-{$themeKey} {
    --theme-accent: var(--theme-primary, {$accent});
}

.theme-{$themeKey} .custom-theme-accent {
    color: var(--theme-primary, {$accent});
}

/* Prevent Tailwind v4 .collapse { visibility: collapse; } from hiding Bootstrap / custom navbars */
.theme-{$themeKey} .navbar-collapse,
.theme-{$themeKey} .navbar-collapse.collapse,
.theme-{$themeKey} nav.navbar,
.theme-{$themeKey} nav.navbar .navbar-nav,
.theme-{$themeKey} header nav,
.theme-{$themeKey} header nav ul {
    visibility: visible !important;
}

.theme-{$themeKey} .custom-theme-btn {
    background-color: var(--theme-primary, {$accent});
    color: var(--theme-on-primary, #ffffff);
    border: 1.5px solid var(--theme-primary, {$accent});
    transition: all 0.25s ease;
}

.theme-{$themeKey} .custom-theme-btn:hover {
    opacity: 0.92;
    box-shadow: 0 12px 26px -6px var(--theme-primary-glow, rgba(56, 189, 248, 0.45));
}
CSS;
    }

    private function defaultHeaderPartial(string $themeKey, string $title): string
    {
        $header = <<<'BLADE'
@php
    $brandName = trim(($settings['logo_word_one'] ?? '') . ' ' . ($settings['logo_word_two'] ?? ''));
    if ($brandName === '') {
        $brandName = $settings['site_logo_text'] ?? '__TITLE__';
    }
    $navLinks = [
        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Portfolio', 'url' => route('portfolio'), 'active' => request()->routeIs('portfolio')],
        ['label' => 'Gallery', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
        ['label' => 'Blog', 'url' => route('blog'), 'active' => request()->routeIs('blog*')],
        ['label' => 'FAQ', 'url' => route('faq'), 'active' => request()->routeIs('faq')],
        ['label' => 'Contact', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp

<header id="mainHeader" class="sticky top-0 z-40 border-b border-black/10 dark:border-white/10 bg-white/95 dark:bg-[#09101d]/95 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-base sm:text-lg tracking-tight text-slate-900 dark:text-white min-w-0">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-black shrink-0" style="background: var(--theme-primary); color: var(--theme-on-primary);">
                {{ strtoupper(substr($brandName, 0, 1)) }}
            </span>
            <span class="truncate">{{ $brandName }}</span>
        </a>

        <nav class="hidden lg:flex items-center gap-6 text-xs font-semibold uppercase tracking-wider">
            @foreach($navLinks as $link)
                <a href="{{ $link['url'] }}" class="transition-colors {{ $link['active'] ? 'nav-link-active text-[var(--theme-primary)] font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-[var(--theme-primary)]' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('contact') }}" class="desktop-header-cta hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider custom-theme-btn">
                <span>Contact</span>
                <span>&rarr;</span>
            </a>
            <button id="customThemeMobileToggle" type="button" class="lg:hidden w-9 h-9 rounded-xl border border-black/10 dark:border-white/15 flex items-center justify-center text-slate-800 dark:text-white cursor-pointer" title="Toggle Menu">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    <div id="customThemeMobileMenu" class="hidden lg:hidden px-4 pt-3 pb-4 border-t border-black/10 dark:border-white/10 space-y-1.5">
        <div class="mobile-menu-actions sm:hidden">
            <a href="{{ route('contact') }}" class="mobile-menu-cta rounded-xl"><span>Contact</span><span>&rarr;</span></a>
            <a href="{{ route('cv.download') }}" download class="mobile-menu-cv rounded-xl"><span>Download CV</span><span>&#8595;</span></a>
        </div>
        @foreach($navLinks as $link)
            <a href="{{ $link['url'] }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ $link['active'] ? 'bg-[var(--theme-primary)]/15 text-[var(--theme-primary)] font-bold' : 'text-slate-700 dark:text-slate-300' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
        @auth
            @if(auth()->user()->isAdmin())
                <div class="pt-3 border-t border-black/10 dark:border-white/10 mt-2">
                    <a href="{{ route('admin.dashboard') }}" class="mobile-menu-admin rounded-xl">
                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: var(--theme-primary);"></span>
                        <span>Admin Panel</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            @endif
        @endauth
    </div>
</header>
<script>
    (function() {
        const btn = document.getElementById('customThemeMobileToggle');
        const menu = document.getElementById('customThemeMobileMenu');
        if (btn && menu && btn.dataset.bound !== '1') {
            btn.dataset.bound = '1';
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                menu.classList.toggle('hidden');
                btn.setAttribute('aria-expanded', menu.classList.contains('hidden') ? 'false' : 'true');
            });
        }
    })();
</script>
BLADE;

        return str_replace('__TITLE__', e($title), $header);
    }

    private function defaultFooterPartial(string $themeKey, string $title): string
    {
        return <<<BLADE
<footer class="border-t border-black/10 dark:border-white/10 bg-slate-50 dark:bg-[#070b14] text-slate-600 dark:text-slate-400 py-10 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
        <p class="font-medium">{{ \$settings['copyright_text'] ?? ('© ' . date('Y') . ' ' . (\$settings['site_name'] ?? '{$title}') . '. All Rights Reserved.') }}</p>
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('home') }}" class="hover:text-[var(--theme-primary)] transition-colors">Home</a>
            <a href="{{ route('about') }}" class="hover:text-[var(--theme-primary)] transition-colors">About</a>
            <a href="{{ route('portfolio') }}" class="hover:text-[var(--theme-primary)] transition-colors">Portfolio</a>
            <a href="{{ route('gallery') }}" class="hover:text-[var(--theme-primary)] transition-colors">Gallery</a>
            <a href="{{ route('blog') }}" class="hover:text-[var(--theme-primary)] transition-colors">Blog</a>
            <a href="{{ route('faq') }}" class="hover:text-[var(--theme-primary)] transition-colors">FAQ</a>
            <a href="{{ route('contact') }}" class="hover:text-[var(--theme-primary)] transition-colors">Contact</a>
        </div>
    </div>
</footer>
BLADE;
    }

    private function generateDynamicFallbackPageView(string $themeKey, string $pageSlug, string $title, string $accent, string $description): string
    {
        $headerInclude = "@include('frontend.themes.{$themeKey}.partials.header')";
        $footerInclude = "@include('frontend.themes.{$themeKey}.partials.footer')";

        $body = match ($pageSlug) {
            'index' => <<<'HTML'
<section id="hero" class="py-20 sm:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-5">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-mono font-bold border border-[var(--theme-primary)]/40 text-[var(--theme-primary)]">{{ $settings['hero_tag'] ?? 'PORTFOLIO STUDIO' }}</span>
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight text-slate-900 dark:text-white leading-tight">
                {{ $settings['hero_title_line1'] ?? ($settings['site_name'] ?? 'Creative Studio') }}
                <span class="block custom-theme-accent">{{ $settings['hero_title_line2'] ?? 'Digital Craftsmanship' }}</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">{{ $settings['about_description'] ?? ($settings['hero_subtitle'] ?? '') }}</p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider custom-theme-btn">{{ $settings['hero_cta_text'] ?? 'Start a Project' }} &rarr;</a>
                <a href="{{ route('portfolio') }}" class="px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider border border-black/15 dark:border-white/20 text-slate-800 dark:text-white hover:border-[var(--theme-primary)]">{{ $settings['hero_cta2_text'] ?? 'View Portfolio' }}</a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <div class="rounded-3xl overflow-hidden border border-black/10 dark:border-white/10 bg-slate-100 dark:bg-white/5 aspect-[4/3] shadow-xl">
                @if(!empty($settings['hero_image']))
                    <img src="{{ str_starts_with($settings['hero_image'], 'http') ? $settings['hero_image'] : asset($settings['hero_image']) }}" alt="{{ $settings['site_name'] ?? 'Portfolio' }}" class="w-full h-full object-cover">
                @endif
            </div>
        </div>
    </div>
</section>
<section class="py-16 border-t border-black/10 dark:border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">{{ $settings['portfolio_title'] ?? 'Featured Works' }}</h2>
            <a href="{{ route('portfolio') }}" class="text-xs font-mono font-bold custom-theme-accent hover:underline">All Projects &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects->take(6) as $proj)
                <div class="rounded-2xl overflow-hidden border border-black/10 dark:border-white/10 bg-white dark:bg-white/[0.03] p-5 space-y-3 shadow-sm">
                    <span class="text-[10px] font-mono font-bold uppercase custom-theme-accent">{{ $proj->category ?? 'Project' }}</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $proj->title }}</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-3">{{ $proj->description ?? $proj->subtitle }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
HTML,
            'about' => <<<'HTML'
<section class="py-16 sm:py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="space-y-3">
            <span class="text-xs font-mono font-bold uppercase tracking-widest custom-theme-accent">// {{ $settings['about_tag'] ?? 'ABOUT ME' }}</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white">{{ $settings['about_heading'] ?? ($settings['site_name'] ?? 'About & Experience') }}</h1>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-3xl leading-relaxed">{{ $settings['about_description'] ?? '' }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 rounded-2xl border border-black/10 dark:border-white/10 bg-white dark:bg-white/[0.03] space-y-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Work Experience</h2>
                @foreach($resumeExperience as $exp)
                    <div class="border-l-2 pl-4 border-[var(--theme-primary)] space-y-1">
                        <div class="text-xs font-mono custom-theme-accent">{{ $exp->period ?? '' }}</div>
                        <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $exp->title }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $exp->subtitle ?? $exp->organization ?? '' }}</div>
                    </div>
                @endforeach
            </div>
            <div class="p-6 rounded-2xl border border-black/10 dark:border-white/10 bg-white dark:bg-white/[0.03] space-y-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Core Skills</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($skills as $skill)
                        <span class="px-3 py-1.5 rounded-xl text-xs font-semibold border border-black/10 dark:border-white/10 text-slate-800 dark:text-slate-200">{{ $skill->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
HTML,
            'portfolio' => <<<'HTML'
<section class="py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div>
            <span class="text-xs font-mono font-bold uppercase tracking-widest custom-theme-accent">// SELECTED WORKS</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white mt-2">{{ $settings['portfolio_title'] ?? 'Portfolio Projects' }}</h1>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($projects as $proj)
                @php $pImg = $proj->image_url ?? ($proj->image ?? ''); @endphp
                <div class="rounded-2xl overflow-hidden border border-black/10 dark:border-white/10 bg-white dark:bg-white/[0.03] flex flex-col justify-between">
                    @if(!empty($pImg))
                        <img src="{{ str_starts_with($pImg, 'http') ? $pImg : asset($pImg) }}" alt="{{ $proj->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-5 space-y-2">
                        <span class="text-[10px] font-mono font-bold uppercase custom-theme-accent">{{ $proj->category ?? 'Project' }}</span>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $proj->title }}</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400">{{ $proj->description ?? $proj->subtitle }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-sm text-slate-500">No projects published yet.</div>
            @endforelse
        </div>
    </div>
</section>
HTML,
            'gallery' => <<<'HTML'
<section class="py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-mono font-bold uppercase tracking-widest custom-theme-accent">// VISUAL ARCHIVE</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white mt-2">Gallery Showcase</h1>
            <div class="flex flex-wrap items-center gap-2.5 pt-6">
                <button type="button" onclick="filterCustomGallery('all')" data-cat="all" class="theme-filter-btn is-active px-4 py-2 rounded-xl text-xs font-mono uppercase cursor-pointer">All ({{ $galleries->count() }})</button>
                @foreach($categories as $category)
                    <button type="button" onclick="filterCustomGallery('{{ addslashes($category) }}')" data-cat="{{ $category }}" class="theme-filter-btn px-4 py-2 rounded-xl text-xs font-mono uppercase cursor-pointer">{{ $category }}</button>
                @endforeach
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($galleries as $item)
                <a href="{{ $item->image_url }}" data-category="{{ $item->category }}" class="custom-gallery-item rounded-2xl overflow-hidden border border-black/10 dark:border-white/10 bg-white dark:bg-white/[0.03] block" data-lightbox="custom-gallery" data-title="{{ $item->title }}">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-52 object-cover">
                    <div class="p-3.5 text-sm font-bold text-slate-900 dark:text-white">{{ $item->title }}</div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-sm text-slate-500">No gallery items available.</div>
            @endforelse
        </div>
    </div>
</section>
<script>
    function filterCustomGallery(cat) {
        document.querySelectorAll('.theme-filter-btn').forEach(btn => btn.classList.toggle('is-active', btn.dataset.cat === cat));
        document.querySelectorAll('.custom-gallery-item').forEach(el => {
            el.style.display = (cat === 'all' || el.dataset.category === cat) ? '' : 'none';
        });
    }
</script>
HTML,
            'blog' => <<<'HTML'
<section class="py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div>
            <span class="text-xs font-mono font-bold uppercase tracking-widest custom-theme-accent">// ARTICLES & INSIGHTS</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white mt-2">{{ $settings['blog_title'] ?? 'Latest Articles' }}</h1>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($blogPosts as $post)
                <a href="{{ route('blog.detail', $post->slug) }}" class="rounded-2xl overflow-hidden border border-black/10 dark:border-white/10 bg-white dark:bg-white/[0.03] p-5 space-y-3 block hover:border-[var(--theme-primary)] transition-colors">
                    @if(!empty($post->image))
                        <img src="{{ str_starts_with($post->image, 'http') ? $post->image : asset($post->image) }}" alt="{{ $post->title }}" class="w-full h-44 object-cover rounded-xl">
                    @endif
                    <span class="text-[10px] font-mono font-bold uppercase custom-theme-accent">{{ $post->category ?? 'Article' }}</span>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $post->title }}</h2>
                    <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-3">{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-sm text-slate-500">No articles published yet.</div>
            @endforelse
        </div>
    </div>
</section>
HTML,
            'blog-detail' => <<<'HTML'
<section class="py-16 sm:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <a href="{{ route('blog') }}" class="text-xs font-mono font-bold custom-theme-accent hover:underline">&larr; Back to Blog</a>
        <div class="space-y-3">
            <span class="text-xs font-mono font-bold uppercase custom-theme-accent">{{ $post->category ?? 'Article' }}</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white leading-tight">{{ $post->title }}</h1>
            <p class="text-xs font-mono text-slate-500">{{ $post->published_at ?? $post->date ?? '' }} &bull; By {{ $post->author ?? 'Author' }}</p>
        </div>
        @if(!empty($post->image))
            <img src="{{ str_starts_with($post->image, 'http') ? $post->image : asset($post->image) }}" alt="{{ $post->title }}" class="w-full rounded-2xl max-h-[460px] object-cover">
        @endif
        <div class="prose dark:prose-invert max-w-none text-slate-700 dark:text-slate-300">{!! $post->content ?? $post->excerpt !!}</div>
    </div>
</section>
HTML,
            'faq' => <<<'HTML'
<section class="py-16 sm:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-mono font-bold uppercase tracking-widest custom-theme-accent">// FREQUENTLY ASKED QUESTIONS</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white mt-2">Help &amp; FAQ</h1>
        </div>
        <div class="space-y-4">
            @forelse($faqs as $faq)
                <details class="p-5 rounded-2xl border border-black/10 dark:border-white/10 bg-white dark:bg-white/[0.03] group">
                    <summary class="font-bold text-sm text-slate-900 dark:text-white cursor-pointer flex items-center justify-between gap-4">
                        <span>{{ $faq->question }}</span>
                        <span class="custom-theme-accent font-mono">+</span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-3 leading-relaxed">{{ $faq->answer }}</p>
                </details>
            @empty
                <div class="py-12 text-center text-sm text-slate-500">No FAQs available.</div>
            @endforelse
        </div>
    </div>
</section>
HTML,
            'contact' => <<<'HTML'
<section class="py-16 sm:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-mono font-bold uppercase tracking-widest custom-theme-accent">// REACH OUT</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white mt-2">{{ $settings['contact_title'] ?? 'Contact Me' }}</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300 mt-2">{{ $settings['contact_subtitle'] ?? '' }}</p>
        </div>
        <div id="contactFeedback" class="hidden"></div>
        <form id="contactForm" action="{{ route('contact.submit') }}" method="POST" class="p-6 sm:p-8 rounded-3xl border border-black/10 dark:border-white/10 bg-white dark:bg-white/[0.03] space-y-5 shadow-lg">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="name" required placeholder="Your Full Name *" class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-black/40 text-sm">
                <input type="email" name="email" required placeholder="Your Email Address *" class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-black/40 text-sm">
            </div>
            <input type="text" name="subject" placeholder="Subject" class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-black/40 text-sm">
            <textarea name="message" required rows="5" placeholder="Your Message *" class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-black/40 text-sm"></textarea>
            <button type="submit" class="px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider custom-theme-btn cursor-pointer">Send Message &rarr;</button>
        </form>
    </div>
</section>
HTML,
            default => '',
        };

        $body = str_replace('__TITLE__', e($title), $body);

        return "@extends('frontend.layouts.frontend')\n\n@section('content')\n<div class=\"min-h-screen bg-white dark:bg-[#09101d] text-slate-900 dark:text-white\">\n{$headerInclude}\n{$body}\n{$footerInclude}\n</div>\n@endsection\n";
    }

    /**
     * @return array<int,string>
     */
    private function addThemeAssetSourcesToZip(
        ZipArchive $zip,
        string $singleFilePath,
        string $dirPath,
        string $singleZipTarget,
        string $dirZipTarget,
        string $sharedFallbackFile
    ): array {
        $added = [];

        if (File::exists($singleFilePath)) {
            $zip->addFile($singleFilePath, $singleZipTarget);
            $added[] = $singleZipTarget;
        }

        if (File::isDirectory($dirPath)) {
            foreach (File::allFiles($dirPath) as $file) {
                $relPath = str_replace('\\', '/', $file->getRelativePathname());
                $zipTarget = "{$dirZipTarget}/{$relPath}";
                $zip->addFile($file->getRealPath(), $zipTarget);
                $added[] = $zipTarget;
            }
        }

        if (empty($added) && File::exists($sharedFallbackFile)) {
            $fallbackZipTarget = dirname($singleZipTarget) . '/' . basename($sharedFallbackFile);
            $zip->addFile($sharedFallbackFile, $fallbackZipTarget);
            $added[] = $fallbackZipTarget;
        }

        return $added;
    }

    private function stripRawPhpTags(string $markup): string
    {
        $withoutBlocks = preg_replace('/<\?(?:php|=)?[\s\S]*?\?>/i', '', $markup) ?? $markup;

        return preg_replace('/<\?(?:php|=)?|\?>/i', '', $withoutBlocks) ?? $withoutBlocks;
    }

    private function sanitizeBladeMarkup(string $markup): string
    {
        $clean = $this->stripRawPhpTags($markup);
        return preg_replace('/@php\b.*?@endphp/is', '', $clean) ?? $clean;
    }

    /**
     * @return array<string, mixed>
     */
    private function readManifest(string $sourceRoot): array
    {
        $manifestPath = $sourceRoot . DIRECTORY_SEPARATOR . 'theme.json';
        if (! File::exists($manifestPath)) {
            return [];
        }

        $decoded = json_decode(File::get($manifestPath), true);
        return is_array($decoded) ? $decoded : [];
    }

    private function normalizeThemeKey(string $rawName): string
    {
        $slug = Str::slug($rawName, '_');
        $slug = preg_replace('/[^a-z0-9_]/', '', strtolower($slug)) ?? '';
        $slug = trim($slug, '_');

        if ($slug === '' || preg_match('/^[0-9]/', $slug)) {
            $slug = 'theme_' . $slug;
        }

        return Str::limit($slug, 48, '');
    }

    private function guardThemeKeyWritable(string $themeKey): void
    {
        if (SiteSetting::isDefaultTheme($themeKey)) {
            throw new RuntimeException("'{$themeKey}' is a protected built-in default theme. Please choose another theme name.");
        }

        $customThemes = SiteSetting::getCustomThemes();
        if (isset($customThemes[$themeKey]) || File::isDirectory(resource_path("views/frontend/themes/{$themeKey}"))) {
            throw new RuntimeException("Theme '{$themeKey}' already exists. Please enter a unique theme name or delete the existing uploaded theme first.");
        }
    }

    private function normalizeHexColor(string $hex): string
    {
        $trimmed = ltrim(trim($hex), '#');
        if (preg_match('/^[0-9a-fA-F]{6}$/', $trimmed)) {
            return '#' . strtolower($trimmed);
        }

        return '#38bdf8';
    }

    /**
     * Detect plugin folder and internal relative file path for ZIP paths like
     * plugins/{name}/..., assets/plugins/{name}/..., vendor/{name}/..., or libs/{name}/...
     *
     * @return array{0:string,1:string}|null
     */
    private function detectPluginPath(string $relPath): ?array
    {
        $normalized = ltrim(str_replace('\\', '/', $relPath), '/');

        if (preg_match('#^(?:assets/|css/|js/)?(?:plugins|vendor|libs?|libraries)/([^/]+)/(.+)$#i', $normalized, $m)) {
            $rawName = trim($m[1]);
            $inner = ltrim($m[2], '/');
            $pluginName = trim((string) preg_replace('/[^a-z0-9._-]+/i', '-', strtolower($rawName)), '.-');
            if ($pluginName !== '' && $inner !== '' && ! str_contains($inner, '..')) {
                return [$pluginName, $inner];
            }
        }

        if (preg_match('#^(?:assets/|css/|js/)?(?:plugins|vendor|libs?|libraries)/([^/]+)$#i', $normalized, $m)) {
            $fileName = trim($m[1]);
            if ($fileName !== '' && ! str_contains($fileName, '..')) {
                $stem = pathinfo($fileName, PATHINFO_FILENAME);
                $stem = (string) preg_replace('/\.(min|bundle)$/i', '', $stem);
                $pluginName = trim((string) preg_replace('/[^a-z0-9._-]+/i', '-', strtolower($stem)), '.-');
                if ($pluginName !== '') {
                    return [$pluginName, $fileName];
                }
            }
        }

        return null;
    }

    /**
     * Auto-analyze accent color, swatches, palette label, and description from extracted HTML & CSS.
     *
     * @param array<string, mixed> $manifest
     * @return array{accent:string,description:string,fallback_description:string,swatches:array<int,string>,palette_name:string}
     */
    private function analyzeThemeAppearance(string $sourceRoot, string $title, array $manifest): array
    {
        $accent = '';
        if (! empty($manifest['accent']) && is_string($manifest['accent'])) {
            $accent = $this->normalizeHexColor($manifest['accent']);
        }

        $metaDescription = '';
        if (! empty($manifest['description']) && is_string($manifest['description'])) {
            $metaDescription = trim(strip_tags($manifest['description']));
        }

        $themeCssPool = [];
        $fallbackCssPool = [];
        $htmlFiles = [];

        foreach (File::allFiles($sourceRoot) as $file) {
            $rel = strtolower(str_replace('\\', '/', $file->getRelativePathname()));
            $ext = strtolower($file->getExtension());
            if ($ext === 'css') {
                $content = File::get($file->getRealPath());
                if (preg_match('/(bootstrap|animate|tailwind|normalize|reset|font-?awesome|lightbox|swiper|owl)/i', $rel)) {
                    $fallbackCssPool[] = $content;
                } else {
                    $themeCssPool[] = $content;
                }
            } elseif (in_array($ext, ['html', 'htm'], true)) {
                $htmlFiles[$rel] = $file->getRealPath();
            }
        }

        foreach ($htmlFiles as $rel => $path) {
            $html = File::get($path);
            if ($accent === '' && preg_match('/<meta\b[^>]*name=["\']theme-color["\'][^>]*content=["\'](#[0-9a-f]{3,6})["\']/i', $html, $m)) {
                $accent = $this->normalizeHexColor($this->expandShortHex($m[1]));
            }
            if ($metaDescription === '' && preg_match('/<meta\b[^>]*name=["\']description["\'][^>]*content=["\']([^"\']+)["\']/i', $html, $m)) {
                $candidateDesc = trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if ($candidateDesc !== '') {
                    $metaDescription = Str::limit($candidateDesc, 190);
                }
            }
            $headStyle = $this->extractHeadInlineStyles($html);
            if ($headStyle !== '') {
                $themeCssPool[] = $headStyle;
            }
        }

        $primaryCssBlob = implode("\n", $themeCssPool) . "\n" . implode("\n", $fallbackCssPool);

        if ($accent === '') {
            if (preg_match('/--(?:theme-primary|bs-primary|primary-color|primary|accent-color|accent|brand-color|brand|main-color|color-primary)\s*:\s*(#[0-9a-f]{3,6})\b/i', implode("\n", $themeCssPool), $m)) {
                $accent = $this->normalizeHexColor($this->expandShortHex($m[1]));
            } elseif (preg_match('/--(?:bs-primary|primary|accent)\s*:\s*(#[0-9a-f]{3,6})\b/i', $primaryCssBlob, $m)) {
                $accent = $this->normalizeHexColor($this->expandShortHex($m[1]));
            }
        }

        if ($accent === '' && preg_match_all('/#([0-9a-f]{6})\b/i', implode("\n", $themeCssPool), $hexMatches)) {
            $counts = [];
            foreach ($hexMatches[1] as $rawHex) {
                $hex = '#' . strtolower($rawHex);
                if (! $this->isNeutralColorHex($hex)) {
                    $counts[$hex] = ($counts[$hex] ?? 0) + 1;
                }
            }
            arsort($counts);
            if (! empty($counts)) {
                $accent = (string) array_key_first($counts);
            }
        }

        if ($accent === '') {
            $accent = '#38bdf8';
        }

        $bgSwatch = '#09101d';
        if (preg_match('/(?:background(?:-color)?|--(?:bs-body-bg|dark|bg|surface))\s*:\s*(#[0-9a-f]{3,6})\b/i', implode("\n", $themeCssPool), $bgMatch)) {
            $bgSwatch = $this->expandShortHex(strtolower($bgMatch[1]));
        }

        $secondarySwatch = '#ffffff';
        if (preg_match('/--(?:secondary|accent-secondary|bs-secondary)\s*:\s*(#[0-9a-f]{3,6})\b/i', implode("\n", $themeCssPool), $secMatch)) {
            $secondarySwatch = $this->expandShortHex(strtolower($secMatch[1]));
        }

        $fallbackDescription = "Auto-analyzed HTML theme package ({$title}).";
        $finalDescription = $metaDescription !== '' ? $metaDescription : $fallbackDescription;

        return [
            'accent' => $accent,
            'description' => $finalDescription,
            'fallback_description' => $fallbackDescription,
            'swatches' => array_values(array_unique([$bgSwatch, $accent, $secondarySwatch])),
            'palette_name' => 'Auto-Analyzed Palette',
        ];
    }

    private function expandShortHex(string $hex): string
    {
        $trimmed = ltrim(trim($hex), '#');
        if (strlen($trimmed) === 3 && preg_match('/^[0-9a-fA-F]{3}$/', $trimmed)) {
            return '#' . $trimmed[0] . $trimmed[0] . $trimmed[1] . $trimmed[1] . $trimmed[2] . $trimmed[2];
        }

        return '#' . strtolower($trimmed);
    }

    private function isNeutralColorHex(string $hex): bool
    {
        $trimmed = ltrim(strtolower($hex), '#');
        if (strlen($trimmed) !== 6) {
            return true;
        }
        $r = hexdec(substr($trimmed, 0, 2));
        $g = hexdec(substr($trimmed, 2, 2));
        $b = hexdec(substr($trimmed, 4, 2));

        // Near-grayscale check (very small saturation delta) or near-black/white
        return max($r, $g, $b) - min($r, $g, $b) < 22;
    }

    /**
     * Sort extracted plugin scripts in safe dependency order before theme scripts run.
     *
     * @param array<int,string> $scripts
     * @return array<int,string>
     */
    private function sortPluginScriptOrder(array $scripts): array
    {
        usort($scripts, function (string $a, string $b) {
            $weight = function (string $path): int {
                $lower = strtolower($path);
                return match (true) {
                    str_contains($lower, 'jquery') => 0,
                    str_contains($lower, 'popper') => 1,
                    str_contains($lower, 'bootstrap') => 2,
                    str_contains($lower, 'waypoints') => 3,
                    str_contains($lower, 'easing') => 4,
                    default => 10,
                };
            };

            $wa = $weight($a);
            $wb = $weight($b);
            return $wa === $wb ? strcmp($a, $b) : ($wa <=> $wb);
        });

        return $scripts;
    }

    /**
     * @param array<int,string> $prefixes
     */
    private function stripLeadingDirectoryPrefix(string $path, array $prefixes): string
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        foreach ($prefixes as $prefix) {
            if (str_starts_with(strtolower($normalized), strtolower($prefix))) {
                return ltrim(substr($normalized, strlen($prefix)), '/');
            }
        }

        return $normalized;
    }
}
