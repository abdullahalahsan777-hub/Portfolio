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
    private ReactIconSvgConverter $iconConverter;
    private ThemeAiPersonaReviewer $personaReviewer;

    public function __construct(
        ?ReactIconSvgConverter $iconConverter = null,
        ?ThemeAiPersonaReviewer $personaReviewer = null
    ) {
        $this->iconConverter = $iconConverter ?? new ReactIconSvgConverter();
        $this->personaReviewer = $personaReviewer ?? new ThemeAiPersonaReviewer();
    }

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

        ProcessUploadedThemeJob::dispatch($jobId, $queuedZipPath, $meta, $userId);

        $cliWorkerLaunched = $this->launchBackgroundQueueWorker();
        $queueDriver = (string) config('queue.default', 'sync');

        $jobRecord = SiteSetting::upsertThemeUploadJob($jobId, [
            'queue_driver' => $queueDriver,
            'cli_worker_launched' => $cliWorkerLaunched,
        ]);

        $this->notifyThemeEvent(
            'upload.queued',
            "Theme Upload Queued (1/7): {$displayTitle}",
            "{$uploaderName} ({$uploaderRole}) uploaded '{$originalName}' ({$normalizedKey}) to queue '{$queueDriver}'" . ($cliWorkerLaunched ? ' with background CLI worker launched.' : ' (sync/worker execution pending).'),
            $userId,
            [
                'action' => 'upload',
                'step' => 1,
                'total_steps' => 7,
                'job_id' => $jobId,
                'theme_key' => $normalizedKey,
                'theme_title' => $displayTitle,
                'zip_filename' => $originalName,
                'queue_driver' => $queueDriver,
                'cli_worker_launched' => $cliWorkerLaunched,
            ],
            'settings',
            'sky',
            true
        );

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
            if ($accentInput !== '') {
                $analyzedMeta['accent'] = $accent;
                $analyzedMeta['on_accent'] = $this->calculateYiq($accent) >= 128 ? '#0f172a' : '#ffffff';
                $analyzedMeta['swatches'] = array_values(array_unique([$analyzedMeta['bg_color'], $accent, $analyzedMeta['text_color']]));
            }
            $descInput = trim((string) ($meta['description'] ?? ''));
            $description = $descInput !== '' ? $descInput : $analyzedMeta['description'];
            $swatches = $analyzedMeta['swatches'];

            $actorUserId = isset($meta['uploaded_by']) && is_numeric($meta['uploaded_by']) ? (int) $meta['uploaded_by'] : null;

            $result = $this->scaffoldThemeFromDirectory($sourceRoot, $themeKey, $title, $accent, $description, $manifest, $analyzedMeta);

            // Analyze all extracted pages, gather documents, create PHP Seeder file, and seed into database
            $documents = $this->analyzeThemeDocuments($sourceRoot, $themeKey, $title, $description, $result['assets'] ?? []);
            $this->pushThemeContent($documents['theme_contents'], $themeKey, 'general', 'colors', 'theme_bg_color', $analyzedMeta['bg_color']);
            $this->pushThemeContent($documents['theme_contents'], $themeKey, 'general', 'colors', 'theme_surface_color', $analyzedMeta['surface_color']);
            $this->pushThemeContent($documents['theme_contents'], $themeKey, 'general', 'colors', 'theme_text_color', $analyzedMeta['text_color']);
            $this->pushThemeContent($documents['theme_contents'], $themeKey, 'general', 'colors', 'theme_accent_color', $accent);

            if ($descInput === '' && $description === $analyzedMeta['fallback_description']) {
                $richIntro = trim((string) ($documents['theme_contents']['hero_subtitle'] ?? ($documents['theme_contents']['about_description'] ?? '')));
                if ($richIntro !== '') {
                    $description = Str::limit($richIntro, 180);
                }
            }

            if ($jobId) {
                SiteSetting::upsertThemeUploadJob($jobId, [
                    'stage' => 'Verified page text & background colors, extracted views/CSS/JS/plugins. Seeding DB...',
                ]);
            }

            $this->notifyThemeEvent(
                'upload.extracted',
                "Theme Files, Icons & Colors Checked (3/7): {$title}",
                "Scaffolded " . count($result['pages'] ?? []) . " view(s), " . count($result['plugins'] ?? []) . " plugin(s), converted React SVG icons. Colors verified: bg {$analyzedMeta['bg_color']}, text {$analyzedMeta['text_color']}, accent {$accent}.",
                $actorUserId,
                [
                    'action' => 'upload',
                    'step' => 3,
                    'total_steps' => 7,
                    'job_id' => $jobId,
                    'theme_key' => $themeKey,
                    'theme_title' => $title,
                    'pages_count' => count($result['pages'] ?? []),
                    'plugins' => $result['plugins'] ?? [],
                    'color_config' => [
                        'bg_color' => $analyzedMeta['bg_color'],
                        'surface_color' => $analyzedMeta['surface_color'],
                        'text_color' => $analyzedMeta['text_color'],
                        'accent' => $accent,
                        'is_dark' => $analyzedMeta['is_dark'],
                        'contrast_adjusted' => $analyzedMeta['contrast_adjusted'],
                    ],
                ],
                'settings',
                'indigo',
                true
            );

            $seederInfo = $this->generateAndRunThemeSeeder($themeKey, $title, $documents);
            $seededTotal = (int) array_sum($seederInfo['counts'] ?? []);

            if ($jobId) {
                SiteSetting::upsertThemeUploadJob($jobId, [
                    'stage' => 'Generated seeder and seeded database records. Running layout, contrast, and isolation checks...',
                ]);
            }

            $this->notifyThemeEvent(
                'upload.seeded',
                "Theme Analyzed & Database Seeded (4/7): {$title}",
                "Generated {$seederInfo['seeder_file']} and seeded {$seededTotal} database record(s) for '{$themeKey}'.",
                $actorUserId,
                [
                    'action' => 'upload',
                    'step' => 4,
                    'total_steps' => 7,
                    'job_id' => $jobId,
                    'theme_key' => $themeKey,
                    'theme_title' => $title,
                    'seeder_file' => $seederInfo['seeder_file'],
                    'seeded_summary' => $seederInfo['counts'] ?? [],
                    'seeded_total' => $seededTotal,
                ],
                'settings',
                'purple',
                true
            );

            $aiReview = $this->personaReviewer->reviewAndRefine(
                $themeKey,
                $title,
                $analyzedMeta + ['accent' => $accent],
                $result,
                $seederInfo
            );
            $personaTitles = array_values(array_filter(array_map(
                static fn (mixed $p): string => is_array($p) ? (string) ($p['title'] ?? $p['id'] ?? '') : (string) $p,
                $aiReview['personas_applied'] ?? []
            )));

            if ($jobId) {
                SiteSetting::upsertThemeUploadJob($jobId, [
                    'stage' => 'Completed design, contrast, and stylesheet isolation checks via uploaded_theme_host.css. Registering theme...',
                ]);
            }

            $this->notifyThemeEvent(
                'upload.ai_reviewed',
                "Design & Contrast Check Complete (5/7): {$title}",
                "Theme \"{$title}\" (key: {$themeKey}) passed layout, contrast, and stylesheet isolation checks using uploaded_theme_host.css across " . count($personaTitles) . " review areas (" . implode(', ', $personaTitles) . ").",
                $actorUserId,
                [
                    'action' => 'upload',
                    'step' => 5,
                    'total_steps' => 7,
                    'job_id' => $jobId,
                    'theme_key' => $themeKey,
                    'theme_title' => $title,
                    'ai_personas' => $personaTitles,
                    'style_isolation' => $aiReview['style_isolation'] ?? 'uploaded_theme_host.css',
                    'ai_review_report' => "public/themes/{$themeKey}/ai-persona-review.json",
                ],
                'settings',
                'cyan',
                true
            );

            $uploader = $actorUserId ? User::find($actorUserId) : null;
            $uploaderIsSuperAdmin = (bool) ($meta['uploaded_by_superadmin'] ?? ($uploader instanceof User && $uploader->isSuperAdmin()));
            $uploaderRole = (string) ($meta['uploaded_by_role'] ?? ($uploader instanceof User ? ($uploaderIsSuperAdmin ? 'superadmin' : ($uploader->role ?? 'user')) : 'user'));
            $uploaderName = (string) ($meta['uploaded_by_name'] ?? ($uploader?->name ?? 'System'));
            $detectedMode = ! empty($analyzedMeta['is_dark']) ? 'dark' : 'light';

            SiteSetting::registerCustomTheme($themeKey, [
                'name' => $title,
                'short' => Str::limit($title, 18, ''),
                'color' => $accent,
                'accent' => $accent,
                'active_bg' => $analyzedMeta['active_bg'],
                'desc_class' => 'text-slate-400',
                'label_class' => 'text-sky-300',
                'badge' => 'bg-sky-500/20 text-sky-300 border-sky-500/30',
                'border' => 'border-sky-500',
                'description' => e($description),
                'swatches' => $swatches,
                'palette_name' => $analyzedMeta['palette_name'],
                'default_mode' => $detectedMode,
                'color_config' => [
                    'bg_color' => $analyzedMeta['bg_color'],
                    'surface_color' => $analyzedMeta['surface_color'],
                    'text_color' => $analyzedMeta['text_color'],
                    'muted_text_color' => $analyzedMeta['muted_text_color'],
                    'border_color' => $analyzedMeta['border_color'],
                    'input_bg' => $analyzedMeta['input_bg'],
                    'accent' => $accent,
                    'on_accent' => $analyzedMeta['on_accent'],
                    'is_dark' => $analyzedMeta['is_dark'],
                    'default_mode' => $detectedMode,
                    'contrast_adjusted' => $analyzedMeta['contrast_adjusted'],
                ],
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
                'ai_review' => $aiReview,
                'uploaded_at' => now()->toDateTimeString(),
            ]);

            SiteSetting::set('active_theme', $themeKey, 'theme');
            SiteSetting::set('theme_mode', $detectedMode, 'theme');
            if (function_exists('session') && app()->bound('session') && session()->isStarted()) {
                if (session()->has('user_theme')) {
                    session(['user_theme' => $themeKey]);
                }
                session(['user_theme_mode' => $detectedMode]);
            }

            $this->notifyThemeEvent(
                'upload.registered',
                "Theme Registered & Activated (6/7): {$title}",
                "Registered '{$themeKey}' in Theme Settings, auto-detected {$detectedMode} mode, and activated it automatically ({$uploaderRole}: {$uploaderName}).",
                $actorUserId,
                [
                    'action' => 'upload',
                    'step' => 6,
                    'total_steps' => 7,
                    'job_id' => $jobId,
                    'theme_key' => $themeKey,
                    'theme_title' => $title,
                    'active_theme' => $themeKey,
                    'theme_mode' => $detectedMode,
                ],
                'settings',
                'emerald',
                true
            );

            return $result + [
                'theme_key' => $themeKey,
                'name' => $title,
                'accent' => $accent,
                'default_mode' => $detectedMode,
                'seeder_file' => $seederInfo['seeder_file'],
                'seeder_class' => $seederInfo['seeder_class'],
                'seeded_summary' => $seederInfo['counts'],
                'ai_review' => $aiReview,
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

            // Include generated database seeder and AI review report if present
            $seederRel = $meta['seeder_file'] ?? null;
            if (is_string($seederRel) && File::exists(base_path($seederRel))) {
                $zip->addFile(base_path($seederRel), 'seeders/' . basename($seederRel));
            }

            $aiReviewPath = public_path("themes/{$themeKey}/ai-persona-review.json");
            if (File::exists($aiReviewPath)) {
                $zip->addFile($aiReviewPath, 'ai-persona-review.json');
            }

            $manifestPayload = json_encode([
                'key' => $themeKey,
                'name' => $meta['name'] ?? $themeKey,
                'short' => $meta['short'] ?? $themeKey,
                'accent' => $meta['color'] ?? '#00e5ff',
                'color_config' => $meta['color_config'] ?? [],
                'description' => strip_tags((string) ($meta['description'] ?? '')),
                'is_custom' => ! SiteSetting::isDefaultTheme($themeKey),
                'views' => $viewFiles,
                'css_files' => $cssFiles,
                'js_files' => $jsFiles,
                'assets' => $assetFiles,
                'plugins' => $pluginNames,
                'plugin_files' => $exportedPluginFiles,
                'seeder_file' => $seederRel,
                'ai_review' => $meta['ai_review'] ?? null,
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
     * Notify every Superadmin and Admin (with independent per-recipient notification records
     * so each has isolated read state, unread badge counts, and live broadcasts), plus the actor.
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
        $adminRecipients = User::query()
            ->where(function ($q) {
                $q->whereIn('role', ['superadmin', 'admin'])
                    ->orWhere('id', 1);
            })
            ->get(['id', 'name', 'role']);

        $recipientAdminIds = $adminRecipients
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $recipients = [];
        foreach ($adminRecipients as $adminUser) {
            $recipients[(int) $adminUser->id] = $adminUser->isSuperAdmin() ? 'superadmin' : ($adminUser->role ?? 'admin');
        }
        if ($actor instanceof User && ! isset($recipients[(int) $actor->id])) {
            $recipients[(int) $actor->id] = $actor->role ?? 'user';
        }

        $actionUrl = null;
        try {
            $actionUrl = route('admin.settings.theme');
        } catch (\Throwable) {
            $actionUrl = '/admin/settings/theme';
        }

        $baseData = array_merge($extraData, [
            'module' => 'theme',
            'event' => $event,
            'actor_id' => $actorUserId,
            'actor_name' => $actor?->name ?? 'System',
            'actor_role' => $actor instanceof User ? ($actor->isSuperAdmin() ? 'superadmin' : ($actor->role ?? 'user')) : 'system',
            'notify_roles' => ['superadmin', 'admin'],
            'notified_admin_ids' => $recipientAdminIds,
        ]);

        if (empty($recipients)) {
            $fallbackPayload = [
                'user_id' => $actorUserId,
                'type' => 'settings',
                'title' => $title,
                'message' => $message,
                'action_url' => $actionUrl,
                'icon' => $icon,
                'color' => $color,
                'data' => $baseData,
            ];

            if ($sync) {
                Notification::recordSync($fallbackPayload);
            } else {
                Notification::record($fallbackPayload);
            }

            return;
        }

        foreach ($recipients as $recipientId => $recipientRole) {
            $payload = [
                'user_id' => $recipientId,
                'type' => 'settings',
                'title' => $title,
                'message' => $message,
                'action_url' => $actionUrl,
                'icon' => $icon,
                'color' => $color,
                'data' => array_merge($baseData, [
                    'target_user_id' => $recipientId,
                    'target_user_role' => $recipientRole,
                ]),
            ];

            if ($sync) {
                Notification::recordSync($payload);
            } else {
                Notification::record($payload);
            }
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
            "Theme Removal Queued (1/5): {$themeTitle}",
            "{$actorName} ({$actorRole}) queued background deletion for uploaded theme '{$themeKey}'.",
            $userId,
            [
                'action' => 'delete',
                'step' => 1,
                'total_steps' => 5,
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
            "Theme Files & Plugins Removed (3/5): {$themeTitle}",
            "Removed views, CSS/JS, public assets, seeder, and " . count($deletedPlugins) . " plugin folder(s) for '{$themeKey}'.",
            $actorUserId,
            [
                'action' => 'delete',
                'step' => 3,
                'total_steps' => 5,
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
            "Theme Database Cleaned (4/5): {$themeTitle}",
            "Deleted {$deletedDbRows} seeded database record(s) and unregistered '{$themeKey}' from Theme Settings.",
            $actorUserId,
            [
                'action' => 'delete',
                'step' => 4,
                'total_steps' => 5,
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
    private function launchBackgroundQueueWorker(): bool
    {
        if (config('queue.default') === 'sync' || app()->runningUnitTests()) {
            return false;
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
                return true;
            }
            return false;
        }

        @exec($cmd . ' > /dev/null 2>&1 &');
        return true;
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
                $footerCopy = $this->firstNodeText(
                    $xpath,
                    '//footer//*[contains(.,"©")] | //footer//p | //footer | //*[contains(translate(@class,"COPYRIGHT","copyright"),"copyright")]//p | //*[contains(translate(@class,"COPYRIGHT","copyright"),"copyright")]'
                );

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
                $resolvedCopyright = $footerCopy !== '' ? Str::limit($footerCopy, 200) : ('© ' . date('Y') . ' ' . $title . '. All Rights Reserved.');
                $this->pushThemeContent($documents['theme_contents'], $themeKey, 'general', 'footer', 'copyright_text', $resolvedCopyright);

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
     * Analyze extracted files and build views, CSS, JS, color tokens, and public assets cleanly.
     *
     * @param array<string, mixed> $manifest
     * @param array<string, mixed> $colorConfig
     * @return array<string, mixed>
     */
    private function scaffoldThemeFromDirectory(
        string $sourceRoot,
        string $themeKey,
        string $title,
        string $accent,
        string $description,
        array $manifest,
        array $colorConfig = []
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
                $isFrameworkCss = preg_match('/(?:bootstrap|normalize|reset|animate|tailwind)/i', $cleanCssRel) === 1;
                $rewrittenCss = $this->rewriteCssUrls($rawCss, $themeKey);
                if (! $isFrameworkCss) {
                    $rewrittenCss = $this->rewriteCssForDynamicMaterialPalette($rewrittenCss, $accent);
                }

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

        $baseThemeCss = $this->buildThemeEntryCss($themeKey, $accent, $colorConfig);
        File::put(resource_path("css/frontend/{$themeKey}.css"), $baseThemeCss);
        File::put("{$publicCssDir}/{$themeKey}_theme_base.css", $baseThemeCss);
        array_unshift($cssFiles, "themes/{$themeKey}/css/{$themeKey}_theme_base.css");

        if (! empty($colorConfig)) {
            File::put(
                public_path("themes/{$themeKey}/colors.json"),
                (string) json_encode([
                    'bg_color' => $colorConfig['bg_color'] ?? '#09101d',
                    'surface_color' => $colorConfig['surface_color'] ?? '#111827',
                    'text_color' => $colorConfig['text_color'] ?? '#f8fafc',
                    'muted_text_color' => $colorConfig['muted_text_color'] ?? '#94a3b8',
                    'border_color' => $colorConfig['border_color'] ?? 'rgba(255,255,255,0.14)',
                    'input_bg' => $colorConfig['input_bg'] ?? 'rgba(0,0,0,0.35)',
                    'accent' => $accent,
                    'on_accent' => $colorConfig['on_accent'] ?? '#ffffff',
                    'is_dark' => (bool) ($colorConfig['is_dark'] ?? true),
                    'contrast_adjusted' => (bool) ($colorConfig['contrast_adjusted'] ?? false),
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
            );
        }

        $baseThemeJs = "// Custom theme runtime bootstrap for {$themeKey}\nwindow.__PORTFOLIO_THEME__ = '{$themeKey}';\n";
        File::put(resource_path("js/frontend/{$themeKey}.js"), $baseThemeJs);
        if (empty($jsFiles)) {
            File::put("{$publicJsDir}/{$themeKey}.js", $baseThemeJs);
            $jsFiles[] = "themes/{$themeKey}/js/{$themeKey}.js";
        }

        // Write lightweight safe runtime guard so missing optional plugins never halt theme scripts or leave spinners visible
        $runtimeGuardJs = $this->buildRuntimeGuardJs($themeKey);
        File::put("{$publicJsDir}/00_runtime_guard.js", $runtimeGuardJs);
        array_unshift($jsFiles, "themes/{$themeKey}/js/00_runtime_guard.js");

        $createdPages = [];
        $cdnScripts = [];
        $inlineHeadCss = '';
        if (! empty($bladeFiles)) {
            $createdPages = $this->importBladeTemplates($bladeFiles, $viewBase, $themeKey, $manifest);
        } elseif (! empty($htmlFiles)) {
            [$createdPages, $cdnLinks, $cdnScripts, $inlineHeadCss] = $this->importHtmlTemplates($htmlFiles, $viewBase, $themeKey, $title, $cssFiles, $colorConfig);
        } else {
            throw new RuntimeException('No HTML or Blade template files were found inside the uploaded ZIP archive.');
        }

        if ($inlineHeadCss !== '') {
            $headCssName = "{$themeKey}_inline_head.css";
            $rewrittenHeadCss = $this->rewriteCssForDynamicMaterialPalette(
                $this->rewriteCssUrls($inlineHeadCss, $themeKey),
                $accent
            );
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
            $content = $this->sanitizePromoAdsAndOwnerBranding($content, $themeKey, (string) ($manifest['name'] ?? $themeKey));
            $content = $this->rewriteHtmlAssetAndRouteLinks($content, $themeKey);
            $content = $this->autoConfigureSettingsAndSocialLinks($content, $themeKey, (string) ($manifest['name'] ?? $themeKey));
            $content = $this->iconConverter->convertHtmlIconsToReactSvg($content);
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
     * @param array<string, mixed> $colorConfig
     * @return array{0:array<int,string>,1:array<int,string>,2:array<int,string>,3:string}
     */
    private function importHtmlTemplates(array $htmlFiles, string $viewBase, string $themeKey, string $title, array $localCssFiles = [], array $colorConfig = []): array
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

            $bodyClass = '';
            $bodyHtml = $rawHtml;
            if (preg_match('/<body\b([^>]*)>(.*?)<\/body>/is', $rawHtml, $bodyMatch)) {
                if (preg_match('/\bclass\s*=\s*(["\'])(.*?)\1/is', $bodyMatch[1], $clsMatch)) {
                    $bodyClass = trim($clsMatch[2]);
                }
                $bodyHtml = $bodyMatch[2];
            }

            $bodyHtml = $this->stripRawPhpTags($bodyHtml);
            // Remove duplicate fullscreen template spinners/preloaders; frontend layout renders its own preloader
            $bodyHtml = preg_replace('/<!--\s*Spinner\s*Start\s*-->.*?<!--\s*Spinner\s*End\s*-->/is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('/<div\b[^>]*\bid\s*=\s*["\'](?:spinner|preloader)["\'][^>]*>.*?<\/div>/is', '', $bodyHtml) ?? $bodyHtml;

            // Strip local CSS/JS and duplicate jQuery CDNs; all scripts/styles are loaded deterministically in frontend layout
            $bodyHtml = preg_replace('#<script\b[^>]*\bsrc=["\'](?:https?:)?//[^"\']*jquery(?:\.min|\.slim(?:\.min)?)?\.js(?:\?[^"\']*)?["\'][^>]*>\s*</script>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('#<script\b[^>]*\bsrc=["\'](?!(?:https?:)?//|https?://)[^"\']+\.m?js(?:\?[^"\']*)?["\'][^>]*>\s*</script>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('#<script\b[^>]*\bsrc=["\'](?:https?:)?//[^"\']+["\'][^>]*>\s*</script>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('#<link\b[^>]*\brel=["\']stylesheet["\'][^>]*\bhref=["\'][^"\']+["\'][^>]*>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = preg_replace('#<link\b[^>]*\bhref=["\'][^"\']+["\'][^>]*\brel=["\']stylesheet["\'][^>]*>#is', '', $bodyHtml) ?? $bodyHtml;
            $bodyHtml = $this->sanitizePromoAdsAndOwnerBranding($bodyHtml, $themeKey, $title);
            $bodyHtml = $this->rewriteHtmlAssetAndRouteLinks($bodyHtml, $themeKey);
            $bodyHtml = $this->autoConfigureSettingsAndSocialLinks($bodyHtml, $themeKey, $title);
            $bodyHtml = $this->checkPageMarkupTextAndBgColors($bodyHtml, $colorConfig);
            $bodyHtml = $this->iconConverter->convertHtmlIconsToReactSvg($bodyHtml);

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
                        $partialHeader = $this->ensureImportantHeaderMenus($partialHeader);
                        File::put("{$viewBase}/partials/header.blade.php", trim($partialHeader) . "\n");
                        $bodyHtml = str_replace($headerMatch, "@include('frontend.themes.{$themeKey}.partials.header')", $bodyHtml);
                        $headerExtracted = true;
                    }
                }
                if (! $footerExtracted) {
                    $footerMatch = $this->extractFooterFragment($bodyHtml);
                    if ($footerMatch !== null) {
                        File::put("{$viewBase}/partials/footer.blade.php", trim($footerMatch) . "\n");
                        $bodyHtml = str_replace($footerMatch, "@include('frontend.themes.{$themeKey}.partials.footer')", $bodyHtml);
                        $footerExtracted = true;
                    }
                }
            } else {
                if ($headerExtracted) {
                    if (preg_match('/<header\b[^>]*>.*?<\/header>/is', $bodyHtml, $hInner)) {
                        $bodyHtml = str_replace($hInner[0], "@include('frontend.themes.{$themeKey}.partials.header')", $bodyHtml);
                    } elseif (preg_match('/<nav\b[^>]*class=["\'][^"\']*navbar[^"\']*["\'][^>]*>.*?<\/nav>/is', $bodyHtml, $nInner)) {
                        $bodyHtml = str_replace($nInner[0], "@include('frontend.themes.{$themeKey}.partials.header')", $bodyHtml);
                    }
                }
                if ($footerExtracted) {
                    $innerFooterMatch = $this->extractFooterFragment($bodyHtml);
                    if ($innerFooterMatch !== null) {
                        $bodyHtml = str_replace($innerFooterMatch, "@include('frontend.themes.{$themeKey}.partials.footer')", $bodyHtml);
                    }
                }
            }

            $wrappedBlade = $this->wrapWithFrontendLayout($bodyHtml, $themeKey, ! str_contains($bodyHtml, 'partials.header'), ! str_contains($bodyHtml, 'partials.footer'), $bodyClass);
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

    /**
     * Extract footer markup from either native <footer> tags, HTML comment blocks (<!-- Footer Start --> ... <!-- copyright End -->),
     * or container <div class="...footer..."> blocks (optionally followed by a <div class="...copyright..."> block).
     */
    private function extractFooterFragment(string $html): ?string
    {
        if (preg_match('/<footer\b[^>]*>.*?<\/footer>/is', $html, $m)) {
            $fragment = $m[0];
            $pos = strpos($html, $fragment);
            if ($pos !== false) {
                $after = substr($html, $pos + strlen($fragment));
                if (preg_match('/^\s*(?:<!--\s*copyright\s*start\s*-->\s*)?(<div\b[^>]*class=["\'][^"\']*\bcopyright\b[^"\']*["\'][^>]*>)/is', $after, $cm)) {
                    $copyBlock = $this->extractBalancedDivAfter($after, $cm[1]);
                    if ($copyBlock !== null) {
                        $fragment .= "\n" . $copyBlock;
                    }
                }
            }

            return $fragment;
        }

        if (preg_match('/<!--\s*Footer\s*Start\s*-->.*?<!--\s*(?:copyright\s*End|Footer\s*End)\s*-->/is', $html, $commentMatch)) {
            $block = $commentMatch[0];
            // Extend through trailing copyright comment block if present immediately after Footer End
            $pos = strpos($html, $block);
            if ($pos !== false && ! stripos($block, 'copyright End')) {
                $after = substr($html, $pos + strlen($block));
                if (preg_match('/^\s*<!--\s*copyright\s*Start\s*-->.*?<!--\s*copyright\s*End\s*-->/is', $after, $extraCopy)) {
                    return $block . $extraCopy[0];
                }
            }

            return $block;
        }

        if (preg_match('/<div\b[^>]*class=["\'][^"\']*\b(?:site-footer|footer-area|footer-section|footer)\b[^"\']*["\'][^>]*>/i', $html, $divStart)) {
            $pos = strpos($html, $divStart[0]);
            if ($pos !== false) {
                $slice = substr($html, $pos);
                $footerDiv = $this->extractBalancedDivAtStart($slice);
                if ($footerDiv !== null) {
                    $after = substr($slice, strlen($footerDiv));
                    if (preg_match('/^\s*(?:<!--\s*copyright\s*start\s*-->\s*)?(<div\b[^>]*class=["\'][^"\']*\bcopyright\b[^"\']*["\'][^>]*>)/is', $after, $cm)) {
                        $copyBlock = $this->extractBalancedDivAfter($after, $cm[1]);
                        if ($copyBlock !== null) {
                            $footerDiv .= "\n" . $copyBlock;
                        }
                    }

                    return $footerDiv;
                }
            }
        }

        return null;
    }

    private function extractBalancedDivAfter(string $haystack, string $openTag): ?string
    {
        $pos = strpos($haystack, $openTag);
        if ($pos === false) {
            return null;
        }

        return $this->extractBalancedDivAtStart(substr($haystack, $pos));
    }

    private function extractBalancedDivAtStart(string $slice): ?string
    {
        if (! preg_match_all('/<\/?div\b[^>]*>/i', $slice, $tags, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        $depth = 0;
        foreach ($tags[0] as [$tagHtml, $offset]) {
            if (str_starts_with(strtolower($tagHtml), '</div')) {
                $depth--;
                if ($depth === 0) {
                    return substr($slice, 0, $offset + strlen($tagHtml));
                }
            } else {
                $depth++;
            }
        }

        return null;
    }

    private function wrapWithFrontendLayout(string $bodyHtml, string $themeKey, bool $prependHeader, bool $appendFooter, string $bodyClass = ''): string
    {
        $headerInclude = $prependHeader ? "@include('frontend.themes.{$themeKey}.partials.header')\n" : '';
        $footerInclude = $appendFooter ? "\n@include('frontend.themes.{$themeKey}.partials.footer')" : '';
        $extraClass = $bodyClass !== '' ? ' ' . e($bodyClass) : '';

        return "@extends('frontend.layouts.frontend')\n\n@section('content')\n<div class=\"custom-uploaded-theme min-h-screen{$extraClass}\">\n{$headerInclude}{$bodyHtml}{$footerInclude}\n</div>\n@endsection\n";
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
            if (preg_match('/jquery(?:-[0-9.]+)?(?:\.min|\.slim(?:\.min)?)?\.js(?:\?|$)/i', $url)) {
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
            'about-us' => "{{ route('about') }}",
            'service' => "{{ route('services') }}",
            'services' => "{{ route('services') }}",
            'our-services' => "{{ route('services') }}",
            'portfolio' => "{{ route('portfolio') }}",
            'works' => "{{ route('portfolio') }}",
            'project' => "{{ route('portfolio') }}",
            'projects' => "{{ route('portfolio') }}",
            'gallery' => "{{ route('gallery') }}",
            'blog' => "{{ route('blog') }}",
            'news' => "{{ route('blog') }}",
            'articles' => "{{ route('blog') }}",
            'blog-detail' => "{{ url('/blog') }}",
            'blog_detail' => "{{ url('/blog') }}",
            'single' => "{{ url('/blog') }}",
            'faq' => "{{ route('faq') }}",
            'faqs' => "{{ route('faq') }}",
            'help' => "{{ route('faq') }}",
            'contact' => "{{ route('contact') }}",
            'contact-us' => "{{ route('contact') }}",
            'privacy' => "{{ route('privacy') }}",
            'privacy-policy' => "{{ route('privacy') }}",
            'terms' => "{{ route('terms') }}",
            'terms-condition' => "{{ route('terms') }}",
            'terms-and-conditions' => "{{ route('terms') }}",
            'cookies' => "{{ route('cookies') }}",
            'cookie-policy' => "{{ route('cookies') }}",
            'career' => "{{ route('careers') }}",
            'careers' => "{{ route('careers') }}",
            'pricing' => "{{ url('/page/pricing') }}",
            'resume' => "{{ url('/page/resume') }}",
            'cv' => "{{ url('/page/resume') }}",
            'skills' => "{{ url('/page/skills') }}",
            'team' => "{{ url('/page/team') }}",
            'testimonial' => "{{ url('/page/testimonials') }}",
            'testimonials' => "{{ url('/page/testimonials') }}",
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

        // Auto-configure bare placeholder links (<a href="#">About Us</a>, etc.) to matching application routes
        $textRouteMap = [
            'home' => "{{ route('home') }}",
            'about' => "{{ route('about') }}",
            'about us' => "{{ route('about') }}",
            'service' => "{{ route('services') }}",
            'services' => "{{ route('services') }}",
            'our services' => "{{ route('services') }}",
            'portfolio' => "{{ route('portfolio') }}",
            'project' => "{{ route('portfolio') }}",
            'projects' => "{{ route('portfolio') }}",
            'works' => "{{ route('portfolio') }}",
            'gallery' => "{{ route('gallery') }}",
            'project gallery' => "{{ route('gallery') }}",
            'blog' => "{{ route('blog') }}",
            'news' => "{{ route('blog') }}",
            'faq' => "{{ route('faq') }}",
            'faqs' => "{{ route('faq') }}",
            'help' => "{{ route('faq') }}",
            'contact' => "{{ route('contact') }}",
            'contact us' => "{{ route('contact') }}",
            'privacy' => "{{ route('privacy') }}",
            'privacy policy' => "{{ route('privacy') }}",
            'terms' => "{{ route('terms') }}",
            'terms & condition' => "{{ route('terms') }}",
            'terms & conditions' => "{{ route('terms') }}",
            'terms and conditions' => "{{ route('terms') }}",
            'cookies' => "{{ route('cookies') }}",
            'cookie policy' => "{{ route('cookies') }}",
            'career' => "{{ route('careers') }}",
            'careers' => "{{ route('careers') }}",
            'pricing' => "{{ url('/page/pricing') }}",
            'resume' => "{{ url('/page/resume') }}",
            'skills' => "{{ url('/page/skills') }}",
            'team' => "{{ url('/page/team') }}",
            'testimonial' => "{{ url('/page/testimonials') }}",
            'testimonials' => "{{ url('/page/testimonials') }}",
        ];

        $html = preg_replace_callback('/<a\b([^>]*?)\bhref=(["\'])(?:#|javascript:void\(0\)|)\2([^>]*)>(.*?)<\/a>/is', function (array $m) use ($textRouteMap) {
            $full = $m[0];
            if (stripos($full, 'data-bs-') !== false || stripos($full, 'data-toggle') !== false || stripos($full, 'btn-social') !== false) {
                return $full;
            }
            $label = strtolower(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($m[4]), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? ''));
            if ($label !== '' && isset($textRouteMap[$label])) {
                return '<a' . $m[1] . 'href=' . $m[2] . $textRouteMap[$label] . $m[2] . $m[3] . '>' . $m[4] . '</a>';
            }
            return $full;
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

    /**
     * Ensure all primary portfolio navigation items exist inside the header menu,
     * while secondary/legal/support pages live in the footer.
     */
    private function ensureImportantHeaderMenus(string $headerHtml): string
    {
        $importantMenus = [
            ['label' => 'Home', 'route' => "route('home')", 'match' => 'home'],
            ['label' => 'About', 'route' => "route('about')", 'match' => 'about'],
            ['label' => 'Services', 'route' => "route('services')", 'match' => 'services'],
            ['label' => 'Portfolio', 'route' => "route('portfolio')", 'match' => 'portfolio'],
            ['label' => 'Blog', 'route' => "route('blog')", 'match' => 'blog'],
            ['label' => 'Contact', 'route' => "route('contact')", 'match' => 'contact'],
        ];

        $missingLinks = [];
        foreach ($importantMenus as $menu) {
            $alreadyPresent = stripos($headerHtml, $menu['route']) !== false
                || (bool) preg_match('/>[\s]*' . preg_quote($menu['label'], '/') . '[\s]*</i', $headerHtml);
            if (! $alreadyPresent) {
                $missingLinks[] = $menu;
            }
        }

        if (empty($missingLinks)) {
            return $headerHtml;
        }

        // Insert into the true top-level Bootstrap .navbar-nav container (balanced div match avoids injecting inside .dropdown-menu)
        if (preg_match('/<div\b[^>]*class\s*=\s*["\'][^"\']*\bnavbar-nav\b[^"\']*["\'][^>]*>/i', $headerHtml, $openMatch, PREG_OFFSET_CAPTURE)) {
            $openTag = $openMatch[0][0];
            $startPos = (int) $openMatch[0][1];
            $balancedNav = $this->extractBalancedDivAtStart(substr($headerHtml, $startPos));

            if ($balancedNav !== null) {
                $inner = substr($balancedNav, strlen($openTag), -strlen('</div>'));
                $inject = '';
                foreach ($missingLinks as $menu) {
                    $inject .= "\n                <a href=\"{{ {$menu['route']} }}\" class=\"nav-item nav-link {{ request()->routeIs('{$menu['match']}') ? 'active' : '' }}\">{$menu['label']}</a>";
                }

                $updatedInner = $inner . $inject . "\n            ";
                $updatedNav = $openTag . $updatedInner . '</div>';

                return substr_replace($headerHtml, $updatedNav, $startPos, strlen($balancedNav));
            }
        }

        // Insert into <ul> inside <nav> when list-based navigation is used
        if (preg_match('/(<ul\b[^>]*>)(.*?)(<\/ul>)/is', $headerHtml, $ulMatch)) {
            $inject = '';
            foreach ($missingLinks as $menu) {
                $inject .= "\n                <li class=\"nav-item\"><a href=\"{{ {$menu['route']} }}\" class=\"nav-link {{ request()->routeIs('{$menu['match']}') ? 'active' : '' }}\">{$menu['label']}</a></li>";
            }
            return str_replace($ulMatch[0], $ulMatch[1] . $ulMatch[2] . $inject . "\n            " . $ulMatch[3], $headerHtml);
        }

        return $headerHtml;
    }

    /**
     * Remove previous template owner branding, ads, promo buttons (e.g. "Buy Pro Version"),
     * external marketplace credits, and hardcoded template attribution links.
     */
    private function sanitizePromoAdsAndOwnerBranding(string $html, string $themeKey, string $title): string
    {
        $promoTextRegex = '/\b(buy\s+pro(?:\s+version)?|pro\s+version|get\s+pro|upgrade\s+to\s+pro|purchase\s+pro|buy\s+now|buy\s+theme|purchase\s+theme|download\s+template|download\s+free|free\s+download|get\s+template|get\s+this\s+template|view\s+all\s+templates)\b/i';
        $ownerDomainRegex = '/(htmlcodex\.com|themewagon\.com|colorlib\.com|templatemo\.com|quomodotheme\.com|bootstrapmade\.com|freehtml5\.co|startbootstrap\.com|creative-tim\.com|themeforest\.net|envato\.com)/i';

        // Strip trailing attribution / designer credit phrases FIRST ("Designed By HTML Codex", "Distributed By ThemeWagon", etc.)
        $html = preg_replace('/\s*(?:\|\s*|-\s*|\.\s*)?(?:designed|developed|distributed|created|crafted|made|template|powered)\s+by\s*(?:<a\b[^>]*>.*?<\/a>|html\s*codex|themewagon|colorlib|templatemo|quomodotheme|bootstrapmade|start\s*bootstrap|creative\s*tim|freehtml5|envato|themeforest)[^<]*/is', '', $html) ?? $html;

        // Remove promo/purchase buttons & anchors (e.g., "Buy Pro Version", "Download Template")
        $html = preg_replace_callback('/<(a|button)\b([^>]*)>(.*?)<\/\1>/is', function (array $m) use ($promoTextRegex, $ownerDomainRegex) {
            $attrs = $m[2];
            $inner = $m[3];
            $visibleText = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');

            if ($visibleText !== '' && preg_match($promoTextRegex, $visibleText)) {
                return '';
            }
            if (preg_match($ownerDomainRegex, $attrs) && ! preg_match('/class\s*=\s*["\'][^"\']*copyright/i', $attrs)) {
                return '';
            }

            return $m[0];
        }, $html) ?? $html;

        // Strip any orphaned trailing "Designed By" / "Distributed By" labels left behind after link removal
        $html = preg_replace('/\s*(?:\|\s*|-\s*)?(?:designed|developed|distributed|created|crafted|made|template|powered)\s+by\s*(?=(?:<\/(?:p|span|div|small)>|\s*$))/is', '', $html) ?? $html;

        // Remove standalone credit keywords remaining inside copyright/footer lines
        $html = preg_replace('/\b(?:html\s*codex|themewagon|quomodotheme|bootstrapmade|colorlib|templatemo)\b/i', '', $html) ?? $html;

        // Normalize copyright placeholder owner & year to dynamic site name & current year
        $siteNameBlade = "{{ \$settings['site_name'] ?? \$settings['site_title'] ?? config('app.name', 'Portfolio Studio') }}";
        $html = preg_replace(
            '/(?:&copy;|©)\s*(?:\d{4}\s*[-–]?\s*)?(?:<a\b[^>]*>)?\s*(?:your\s+site\s+name|your\s+company(?:\s+name)?|company\s+name|site\s+name|brand\s+name|seocom|glint)\s*(?:<\/a>)?/iu',
            '&copy; {{ date(\'Y\') }} ' . $siteNameBlade,
            $html
        ) ?? $html;

        // Clean leftover empty separators inside copyright lines (e.g. "All Right Reserved. .")
        $html = preg_replace('/(All\s+Rights?\s+Reserved)\s*\.?\s*\.+/i', '$1.', $html) ?? $html;

        return $html;
    }

    /**
     * Auto-bind uploaded theme brand names, contact details (location, phone, email),
     * and social media icon links directly to dynamic Admin Settings values.
     */
    private function autoConfigureSettingsAndSocialLinks(string $html, string $themeKey, string $title): string
    {
        $brandBlade = "{{ \$settings['site_logo_text'] ?? \$settings['site_name'] ?? \$settings['site_title'] ?? config('app.name', 'Portfolio Studio') }}";
        $locationBlade = "{{ \$settings['contact_location'] ?? \$settings['location'] ?? '' }}";
        $phoneBlade = "{{ \$settings['contact_phone'] ?? \$settings['phone_one'] ?? '' }}";
        $emailBlade = "{{ \$settings['contact_email'] ?? \$settings['email'] ?? '' }}";

        // 1. Auto-configure navbar brand with Settings logo / mini logo / word logo / text lockup
        $detectedBrandText = '';
        $html = preg_replace_callback('/(<a\b[^>]*class\s*=\s*["\'][^"\']*\bnavbar-brand\b[^"\']*["\'][^>]*>)(.*?)(<\/a>)/is', function (array $m) use (&$detectedBrandText) {
            $open = $m[1];
            $inner = $m[2];
            $close = $m[3];

            $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
            if ($plain !== '' && strlen($plain) <= 40 && ! str_contains($plain, '{{')) {
                $detectedBrandText = $plain;
            }

            if (preg_match('/\bhref=(["\'])[^"\']*\1/i', $open)) {
                $open = preg_replace('/\bhref=(["\'])[^"\']*\1/i', 'href="{{ route(\'home\') }}"', $open) ?? $open;
            }

            if (! str_contains($inner, 'frontend.partials.brand-logo')) {
                return $open . "@include('frontend.partials.brand-logo', ['variant' => 'header'])" . $close;
            }

            return $open . $inner . $close;
        }, $html) ?? $html;

        // 2. Replace matching template brand name inside footer heading (e.g. <h2>SEOcom</h2> / <h2>SEO Com</h2>) with Settings logo lockup
        $brandCandidates = array_values(array_filter(array_unique([
            $detectedBrandText,
            trim($title),
            'SEOcom',
            'SEO Com',
            'Your Site Name',
        ]), static fn (string $v): bool => strlen($v) >= 3 && ! str_contains($v, '{{')));

        if (! empty($brandCandidates)) {
            $html = preg_replace_callback('/(<footer\b[^>]*>.*?<\/footer>|<div\b[^>]*class\s*=\s*["\'][^"\']*\bfooter\b[^"\']*["\'][^>]*>.*?<\/div>\s*<\/div>)/is', function (array $fm) use ($brandCandidates) {
                $footerBlock = $fm[0];
                foreach ($brandCandidates as $candidate) {
                    // Match with flexible optional whitespace between words (e.g. "SEOcom" and "SEO Com")
                    $flexPattern = implode('\s*', array_map(
                        static fn (string $ch): string => preg_quote($ch, '/'),
                        str_split(preg_replace('/\s+/', '', $candidate) ?? $candidate)
                    ));
                    $footerBlock = preg_replace(
                        '/(<(?:h[1-4]|span|a)\b[^>]*>)\s*' . $flexPattern . '\s*(<\/(?:h[1-4]|span|a)>)/i',
                        '$1' . "@include('frontend.partials.brand-logo', ['variant' => 'footer'])" . '$2',
                        $footerBlock
                    ) ?? $footerBlock;
                }
                return $footerBlock;
            }, $html) ?? $html;
        }

        // 3. Auto-configure placeholder contact details (address, phone, email) from Settings
        $html = preg_replace(
            '/\b123\s+Street,\s*New\s+York,\s*USA\b/i',
            $locationBlade,
            $html
        ) ?? $html;
        $html = preg_replace(
            '/\b123\s+Main\s+Street[^<]*/i',
            $locationBlade,
            $html
        ) ?? $html;
        $html = preg_replace(
            '/\+?012\s*345\s*67890|\+1\s*\(?234\)?\s*567[\s-]*890\d*/i',
            $phoneBlade,
            $html
        ) ?? $html;
        $html = preg_replace(
            '/\b(?:info|contact|mail|hello|support)@example\.com\b/i',
            $emailBlade,
            $html
        ) ?? $html;

        // Bind mailto:/tel: hrefs cleanly to Settings
        $html = preg_replace('/\bhref=(["\'])mailto:[^"\']*\1/i', 'href="mailto:{{ $settings[\'contact_email\'] ?? $settings[\'email\'] ?? \'\' }}"', $html) ?? $html;
        $html = preg_replace('/\bhref=(["\'])tel:[^"\']*\1/i', 'href="tel:{{ preg_replace(\'/[^+\\d]/\', \'\', $settings[\'contact_phone\'] ?? $settings[\'phone_one\'] ?? \'\') }}"', $html) ?? $html;

        // 4. Auto-configure all Social Media links from Settings (Social Media tab)
        $socialMap = [
            'twitter' => 'social_twitter',
            'x-twitter' => 'social_twitter',
            'facebook' => 'social_facebook',
            'youtube' => 'social_youtube',
            'instagram' => 'social_instagram',
            'linkedin' => 'social_linkedin',
            'github' => 'social_github',
            'pinterest' => 'social_pinterest',
            'tiktok' => 'social_tiktok',
            'dribbble' => 'social_dribbble',
            'behance' => 'social_behance',
        ];

        $html = preg_replace_callback('/<a\b([^>]*)>(.*?)<\/a>/is', function (array $m) use ($socialMap) {
            $attrs = $m[1];
            $inner = $m[2];

            // Skip already-bound Blade social conditionals
            if (str_contains($attrs, 'social_')) {
                return $m[0];
            }

            // Inspect only empty/placeholder/external social links with icon-only or social class markup
            $hasSocialClass = (bool) preg_match('/\b(?:btn-social|social-link|social-icon)\b/i', $attrs);
            $hasIcon = (bool) preg_match('/<(?:i|svg)\b/i', $inner);
            $plainText = trim(strip_tags($inner));
            if (! $hasSocialClass && (! $hasIcon || $plainText !== '')) {
                return $m[0];
            }

            $haystack = strtolower($attrs . ' ' . $inner);
            $matchedKey = null;
            foreach ($socialMap as $token => $settingKey) {
                if (preg_match('/(?:fa-|bi-|icon-|aria-label=["\'][^"\']*|title=["\'][^"\']*|href=["\']https?:\/\/(?:www\.)?)' . preg_quote($token, '/') . '/i', $haystack)) {
                    $matchedKey = $settingKey;
                    break;
                }
            }

            // Fallback check for bare X/Twitter icon SVG paths or class names
            if ($matchedKey === null && $hasSocialClass && str_contains($haystack, 'twitter')) {
                $matchedKey = 'social_twitter';
            }

            if ($matchedKey === null) {
                return $m[0];
            }

            if (preg_match('/\bhref=(["\'])[^"\']*\1/i', $attrs)) {
                $attrs = preg_replace('/\bhref=(["\'])[^"\']*\1/i', 'href="{{ $settings[\'' . $matchedKey . '\'] }}"', $attrs) ?? $attrs;
            } else {
                $attrs .= ' href="{{ $settings[\'' . $matchedKey . '\'] }}"';
            }

            if (! preg_match('/\btarget\s*=/i', $attrs)) {
                $attrs .= ' target="_blank"';
            }
            if (! preg_match('/\brel\s*=/i', $attrs)) {
                $attrs .= ' rel="noopener noreferrer"';
            }

            return "\n@if(!empty(\$settings['{$matchedKey}']))\n<a{$attrs}>{$inner}</a>\n@endif\n";
        }, $html) ?? $html;

        return $html;
    }

    /**
     * Remap extracted theme CSS accent variables & hardcoded accent values to live Material Palette tokens.
     */
    private function rewriteCssForDynamicMaterialPalette(string $css, string $accent): string
    {
        $cleanAccent = ltrim($this->expandShortHex($accent), '#');
        if (strlen($cleanAccent) !== 6) {
            return $css;
        }

        $r = hexdec(substr($cleanAccent, 0, 2));
        $g = hexdec(substr($cleanAccent, 2, 2));
        $b = hexdec(substr($cleanAccent, 4, 2));

        // Bind theme CSS custom properties cleanly to --theme-primary
        $css = preg_replace(
            '/(--(?:bs-primary|primary|primary-color|theme-primary|accent|accent-color|brand|brand-color|main-color)\s*:\s*)(#[0-9a-f]{3,6})(\s*[;!])/i',
            '$1var(--theme-primary, $2)$3',
            $css
        ) ?? $css;

        // Remap direct hex references of the detected theme accent color to var(--theme-primary)
        $accentPattern = '/(?<!var\(--theme-primary,\s)(#[0-9a-f]{6}|#[0-9a-f]{3})(?![0-9a-f])/i';
        $css = preg_replace_callback($accentPattern, function (array $m) use ($cleanAccent) {
            $expanded = ltrim($this->expandShortHex($m[1]), '#');
            if ($expanded === $cleanAccent) {
                return "var(--theme-primary, #{$cleanAccent})";
            }
            return $m[0];
        }, $css) ?? $css;

        // Remap matching rgba(R, G, B, alpha) glow/tint declarations to rgba(var(--theme-primary-rgb), alpha)
        $rgbRegex = '/rgba\(\s*' . $r . '\s*,\s*' . $g . '\s*,\s*' . $b . '\s*,\s*([^)]+)\)/i';
        $css = preg_replace($rgbRegex, 'rgba(var(--theme-primary-rgb), $1)', $css) ?? $css;

        return $css;
    }

    /**
     * @param array<string, mixed> $colorConfig
     */
    private function buildThemeEntryCss(string $themeKey, string $accent, array $colorConfig = []): string
    {
        $bgColor = (string) ($colorConfig['bg_color'] ?? '#09101d');
        $surfaceColor = (string) ($colorConfig['surface_color'] ?? '#111827');
        $textColor = (string) ($colorConfig['text_color'] ?? '#f8fafc');
        $mutedColor = (string) ($colorConfig['muted_text_color'] ?? '#94a3b8');
        $borderColor = (string) ($colorConfig['border_color'] ?? 'rgba(255, 255, 255, 0.14)');
        $inputBg = (string) ($colorConfig['input_bg'] ?? 'rgba(0, 0, 0, 0.35)');
        $onAccent = (string) ($colorConfig['on_accent'] ?? '#ffffff');
        $isDarkOrigin = (bool) ($colorConfig['is_dark'] ?? ($this->calculateYiq($bgColor) < 128));

        // Dual-mode Light & Dark tokens preserving uploaded palette when matched and adapting cleanly when toggled
        $lightBg = $isDarkOrigin ? '#f8fafc' : $bgColor;
        $lightSurface = $isDarkOrigin ? '#ffffff' : $surfaceColor;
        $lightText = $isDarkOrigin ? '#0f172a' : $textColor;
        $lightMuted = '#475569';
        $lightBorder = 'rgba(15, 23, 42, 0.12)';
        $lightInputBg = '#ffffff';

        $darkBg = $isDarkOrigin ? $bgColor : '#080c14';
        $darkSurface = $isDarkOrigin ? $surfaceColor : '#0f172a';
        $darkText = $isDarkOrigin ? $textColor : '#f8fafc';
        $darkMuted = '#94a3b8';
        $darkBorder = 'rgba(255, 255, 255, 0.12)';
        $darkInputBg = 'rgba(2, 6, 23, 0.65)';

        $darkModeOverrideCss = $isDarkOrigin ? "/* Origin mode is DARK — preserving uploaded theme's original dark design */" : <<<CSS
/* Dark Mode Surface, Card, Typography & Navbar Overrides (applied when toggled away from LIGHT origin) */
html.dark .theme-{$themeKey} .custom-uploaded-theme,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme,
.theme-{$themeKey}.dark-mode .custom-uploaded-theme {
    background-color: var(--uploaded-bg) !important;
    color: var(--uploaded-text) !important;
}

html.dark .theme-{$themeKey} .custom-uploaded-theme .bg-white,
html.dark .theme-{$themeKey} .custom-uploaded-theme .bg-light,
html.dark .theme-{$themeKey} .custom-uploaded-theme .hero,
html.dark .theme-{$themeKey} .custom-uploaded-theme .card,
html.dark .theme-{$themeKey} .custom-uploaded-theme .floating-card,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .bg-white,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .bg-light,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .hero,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .card,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .floating-card,
.theme-{$themeKey}.dark-mode .custom-uploaded-theme .bg-white,
.theme-{$themeKey}.dark-mode .custom-uploaded-theme .bg-light,
.theme-{$themeKey}.dark-mode .custom-uploaded-theme .card {
    background-color: var(--uploaded-surface) !important;
    border-color: var(--uploaded-border) !important;
    color: var(--uploaded-text) !important;
}

html.dark .theme-{$themeKey} .custom-uploaded-theme .text-dark,
html.dark .theme-{$themeKey} .custom-uploaded-theme .text-black,
html.dark .theme-{$themeKey} .custom-uploaded-theme h1,
html.dark .theme-{$themeKey} .custom-uploaded-theme h2,
html.dark .theme-{$themeKey} .custom-uploaded-theme h3,
html.dark .theme-{$themeKey} .custom-uploaded-theme h4,
html.dark .theme-{$themeKey} .custom-uploaded-theme h5,
html.dark .theme-{$themeKey} .custom-uploaded-theme h6,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .text-dark,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme h1,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme h2,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme h3,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme h4,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme h5,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme h6 {
    color: var(--uploaded-text) !important;
}

html.dark .theme-{$themeKey} .custom-uploaded-theme .text-muted,
html.dark .theme-{$themeKey} .custom-uploaded-theme .text-secondary,
html.dark .theme-{$themeKey} .custom-uploaded-theme p,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .text-muted,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme p {
    color: var(--uploaded-muted) !important;
}

html.dark .theme-{$themeKey} nav.navbar,
html.dark .theme-{$themeKey} #mainNav,
html.dark .theme-{$themeKey} header,
[color-scheme="dark"] .theme-{$themeKey} nav.navbar,
[color-scheme="dark"] .theme-{$themeKey} #mainNav,
[color-scheme="dark"] .theme-{$themeKey} header,
.theme-{$themeKey}.dark-mode nav.navbar,
.theme-{$themeKey}.dark-mode #mainNav {
    background-color: rgba(10, 15, 29, 0.92) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    backdrop-filter: blur(14px);
}

html.dark .theme-{$themeKey} nav.navbar .nav-link,
html.dark .theme-{$themeKey} nav.navbar .navbar-brand,
html.dark .theme-{$themeKey} header nav a,
[color-scheme="dark"] .theme-{$themeKey} nav.navbar .nav-link,
[color-scheme="dark"] .theme-{$themeKey} nav.navbar .navbar-brand {
    color: #e2e8f0 !important;
}

html.dark .theme-{$themeKey} input,
html.dark .theme-{$themeKey} textarea,
html.dark .theme-{$themeKey} select,
html.dark .theme-{$themeKey} .form-control,
[color-scheme="dark"] .theme-{$themeKey} input,
[color-scheme="dark"] .theme-{$themeKey} textarea,
[color-scheme="dark"] .theme-{$themeKey} .form-control {
    background-color: var(--uploaded-input-bg) !important;
    border-color: var(--uploaded-border) !important;
    color: var(--uploaded-text) !important;
}
CSS;

        $lightModeOverrideCss = ! $isDarkOrigin ? "/* Origin mode is LIGHT — preserving uploaded theme's original light design */" : <<<CSS
/* Light Mode Surface, Card, Typography & Navbar Overrides (applied when toggled away from DARK origin) */
html.light .theme-{$themeKey} .custom-uploaded-theme,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme,
.theme-{$themeKey}.light-mode .custom-uploaded-theme {
    background-color: var(--uploaded-bg) !important;
    color: var(--uploaded-text) !important;
}

html.light .theme-{$themeKey} .custom-uploaded-theme .bg-dark,
html.light .theme-{$themeKey} .custom-uploaded-theme .bg-black,
html.light .theme-{$themeKey} .custom-uploaded-theme .card,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme .bg-dark,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme .bg-black,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme .card,
.theme-{$themeKey}.light-mode .custom-uploaded-theme .bg-dark,
.theme-{$themeKey}.light-mode .custom-uploaded-theme .card {
    background-color: var(--uploaded-surface) !important;
    border-color: var(--uploaded-border) !important;
    color: var(--uploaded-text) !important;
}

html.light .theme-{$themeKey} .custom-uploaded-theme .bg-dark *:not(.btn):not(.btn *):not(.badge):not([class*="primary"]):not(.custom-theme-btn),
html.light .theme-{$themeKey} .custom-uploaded-theme .bg-black *:not(.btn):not(.btn *):not(.badge):not([class*="primary"]),
html.light .theme-{$themeKey} .custom-uploaded-theme footer *,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme .bg-dark *:not(.btn):not(.btn *):not(.badge):not([class*="primary"]),
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme footer * {
    color: var(--uploaded-text);
}

html.light .theme-{$themeKey} .custom-uploaded-theme h1,
html.light .theme-{$themeKey} .custom-uploaded-theme h2,
html.light .theme-{$themeKey} .custom-uploaded-theme h3,
html.light .theme-{$themeKey} .custom-uploaded-theme h4,
html.light .theme-{$themeKey} .custom-uploaded-theme h5,
html.light .theme-{$themeKey} .custom-uploaded-theme h6,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme h1,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme h2,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme h3,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme h4,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme h5,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme h6 {
    color: var(--uploaded-text) !important;
}

html.light .theme-{$themeKey} nav.navbar,
html.light .theme-{$themeKey} #mainNav,
html.light .theme-{$themeKey} header,
[color-scheme="light"] .theme-{$themeKey} nav.navbar,
[color-scheme="light"] .theme-{$themeKey} #mainNav,
[color-scheme="light"] .theme-{$themeKey} header,
.theme-{$themeKey}.light-mode nav.navbar,
.theme-{$themeKey}.light-mode #mainNav {
    background-color: rgba(255, 255, 255, 0.95) !important;
    border-bottom: 1px solid rgba(15, 23, 42, 0.08) !important;
    backdrop-filter: blur(14px);
}

html.light .theme-{$themeKey} nav.navbar .nav-link,
html.light .theme-{$themeKey} nav.navbar .navbar-brand,
html.light .theme-{$themeKey} header nav a,
[color-scheme="light"] .theme-{$themeKey} nav.navbar .nav-link,
[color-scheme="light"] .theme-{$themeKey} nav.navbar .navbar-brand {
    color: #1e293b !important;
}
CSS;

        return <<<CSS
/* Uploaded Portfolio Theme: {$themeKey} — Original Design Preserved + Material Color Swatch & Dual-Mode */
.theme-{$themeKey} {
    --theme-accent: var(--theme-primary, {$accent});
    --bs-primary: var(--theme-primary, {$accent});
    --primary: var(--theme-primary, {$accent});
    --accent: var(--theme-primary, {$accent});
    --uploaded-bg: {$bgColor};
    --uploaded-surface: {$surfaceColor};
    --uploaded-text: {$textColor};
    --uploaded-muted: {$mutedColor};
    --uploaded-border: {$borderColor};
    --uploaded-input-bg: {$inputBg};
    --uploaded-on-accent: {$onAccent};
    --uploaded-accent-ink: var(--theme-primary, {$accent});
    background-color: var(--uploaded-bg);
    color: var(--uploaded-text);
}

/* Explicit Light Mode Tokens (harmonized dynamically with Material Palette) */
html.light .theme-{$themeKey},
[color-scheme="light"] .theme-{$themeKey},
.theme-{$themeKey}.light-mode {
    --uploaded-bg: color-mix(in srgb, {$lightBg} 96%, var(--theme-primary, {$accent}) 4%);
    --uploaded-surface: color-mix(in srgb, {$lightSurface} 97%, var(--theme-primary, {$accent}) 3%);
    --uploaded-text: color-mix(in srgb, {$lightText} 94%, var(--theme-primary, {$accent}) 6%);
    --uploaded-muted: #475569;
    --uploaded-border: color-mix(in srgb, var(--theme-primary, {$accent}) 16%, rgba(15, 23, 42, 0.12));
    --uploaded-input-bg: {$lightInputBg};
    --uploaded-accent-ink: color-mix(in srgb, var(--theme-primary, {$accent}) 76%, #0f172a);
    --bs-body-bg: var(--uploaded-bg);
    --bs-body-color: var(--uploaded-text);
    --bs-card-bg: var(--uploaded-surface);
    --bs-card-color: var(--uploaded-text);
    --bs-border-color: var(--uploaded-border);
    --bs-heading-color: var(--uploaded-text);
    --bs-link-hover-color: var(--uploaded-accent-ink);
}

/* Explicit Dark Mode Tokens (harmonized dynamically with Material Palette) */
html.dark .theme-{$themeKey},
[color-scheme="dark"] .theme-{$themeKey},
.theme-{$themeKey}.dark-mode {
    --uploaded-bg: color-mix(in srgb, {$darkBg} 94%, var(--theme-primary, {$accent}) 6%);
    --uploaded-surface: color-mix(in srgb, {$darkSurface} 92%, var(--theme-primary, {$accent}) 8%);
    --uploaded-text: color-mix(in srgb, {$darkText} 96%, var(--theme-primary, {$accent}) 4%);
    --uploaded-muted: #94a3b8;
    --uploaded-border: color-mix(in srgb, var(--theme-primary, {$accent}) 22%, rgba(255, 255, 255, 0.12));
    --uploaded-input-bg: {$darkInputBg};
    --uploaded-accent-ink: var(--theme-primary, {$accent});
    --bs-body-bg: var(--uploaded-bg);
    --bs-body-color: var(--uploaded-text);
    --bs-card-bg: var(--uploaded-surface);
    --bs-card-color: var(--uploaded-text);
    --bs-border-color: var(--uploaded-border);
    --bs-heading-color: var(--uploaded-text);
    --bs-link-hover-color: var(--theme-primary, {$accent});
}

.theme-{$themeKey},
.theme-{$themeKey} .custom-uploaded-theme,
.theme-{$themeKey} .custom-theme-fallback-page {
    background-color: var(--uploaded-bg);
    color: var(--uploaded-text);
}

.theme-{$themeKey} .custom-theme-surface {
    background-color: var(--uploaded-surface);
    border-color: var(--uploaded-border);
    color: var(--uploaded-text);
}

.theme-{$themeKey} .custom-theme-muted {
    color: var(--uploaded-muted);
}

.theme-{$themeKey} .custom-theme-input {
    background-color: var(--uploaded-input-bg);
    border-color: var(--uploaded-border);
    color: var(--uploaded-text);
}

{$darkModeOverrideCss}

{$lightModeOverrideCss}

/* Always Full-Width Menu & Header Background (eliminates boxed side strips) */
.theme-{$themeKey} header,
.theme-{$themeKey} nav.navbar,
.theme-{$themeKey} #mainNav,
.theme-{$themeKey} .navbar {
    width: 100% !important;
    max-width: 100% !important;
    left: 0 !important;
    right: 0 !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    box-sizing: border-box !important;
}

.theme-{$themeKey} .container-xxl:has(> nav.navbar),
.theme-{$themeKey} .container-xl:has(> nav.navbar),
.theme-{$themeKey} .container-lg:has(> nav.navbar),
.theme-{$themeKey} .container:has(> nav.navbar),
.theme-{$themeKey} .container-xxl:has(> header),
.theme-{$themeKey} .container-xl:has(> header),
.theme-{$themeKey} .container:has(> header),
.theme-{$themeKey} .hero-header > .container-xxl:first-child,
.theme-{$themeKey} .custom-uploaded-theme > .container-xxl:has(nav.navbar) {
    width: 100% !important;
    max-width: 100% !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    background-color: transparent !important;
}

.theme-{$themeKey} nav.navbar {
    padding-left: clamp(1rem, 4vw, 3rem) !important;
    padding-right: clamp(1rem, 4vw, 3rem) !important;
}

/* Keep Footer Mobile & Email on One Single Line (Nowrap) */
.theme-{$themeKey} footer p:has([data-react-icon="phone"]),
.theme-{$themeKey} footer p:has([data-react-icon="envelope"]),
.theme-{$themeKey} footer p:has([class*="fa-phone"]),
.theme-{$themeKey} footer p:has([class*="fa-envelope"]),
.theme-{$themeKey} .footer p:has([data-react-icon="phone"]),
.theme-{$themeKey} .footer p:has([data-react-icon="envelope"]),
.theme-{$themeKey} .footer p:has([class*="fa-phone"]),
.theme-{$themeKey} .footer p:has([class*="fa-envelope"]),
.theme-{$themeKey} footer a[href^="tel:"],
.theme-{$themeKey} footer a[href^="mailto:"],
.theme-{$themeKey} .footer a[href^="tel:"],
.theme-{$themeKey} .footer a[href^="mailto:"] {
    display: flex !important;
    align-items: center !important;
    gap: 0.5rem !important;
    white-space: nowrap !important;
    flex-wrap: nowrap !important;
}

.theme-{$themeKey} footer p:has([data-react-icon="phone"]) svg,
.theme-{$themeKey} footer p:has([data-react-icon="envelope"]) svg,
.theme-{$themeKey} .footer p:has([data-react-icon="phone"]) svg,
.theme-{$themeKey} .footer p:has([data-react-icon="envelope"]) svg {
    flex-shrink: 0 !important;
}

/* Balanced Footer, Copyright & Social Icon Surfaces Across Light and Dark Mode */
html.dark .theme-{$themeKey} .custom-uploaded-theme footer,
html.dark .theme-{$themeKey} .custom-uploaded-theme .footer,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme footer,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .footer,
.theme-{$themeKey}.dark-mode .custom-uploaded-theme footer,
.theme-{$themeKey}.dark-mode .custom-uploaded-theme .footer {
    background-color: var(--uploaded-surface) !important;
    border-top: 1px solid var(--uploaded-border) !important;
    color: var(--uploaded-text) !important;
}

html.dark .theme-{$themeKey} .custom-uploaded-theme .footer a,
html.dark .theme-{$themeKey} .custom-uploaded-theme footer a,
html.dark .theme-{$themeKey} .custom-uploaded-theme .copyright,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .footer a,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme footer a,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .copyright {
    color: var(--uploaded-muted) !important;
}

html.light .theme-{$themeKey} .custom-uploaded-theme footer,
html.light .theme-{$themeKey} .custom-uploaded-theme .footer,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme footer,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme .footer,
.theme-{$themeKey}.light-mode .custom-uploaded-theme footer,
.theme-{$themeKey}.light-mode .custom-uploaded-theme .footer {
    background-color: var(--uploaded-surface) !important;
    border-top: 1px solid var(--uploaded-border) !important;
    color: var(--uploaded-text) !important;
}

html.light .theme-{$themeKey} .custom-uploaded-theme .footer a,
html.light .theme-{$themeKey} .custom-uploaded-theme footer a,
html.light .theme-{$themeKey} .custom-uploaded-theme .copyright,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme .footer a,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme footer a,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme .copyright {
    color: var(--uploaded-muted) !important;
}

.theme-{$themeKey} .custom-uploaded-theme .copyright {
    border-top: 1px solid var(--uploaded-border) !important;
}

.theme-{$themeKey} .custom-uploaded-theme .btn-social {
    background-color: var(--theme-primary, {$accent}) !important;
    border-color: var(--theme-primary, {$accent}) !important;
    color: var(--theme-on-primary, var(--uploaded-on-accent, {$onAccent})) !important;
    transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
}

.theme-{$themeKey} .custom-uploaded-theme .btn-social:hover {
    background-color: color-mix(in srgb, var(--theme-primary, {$accent}) 82%, #0f172a) !important;
    box-shadow: 0 8px 20px -6px var(--theme-primary-glow, rgba(56, 189, 248, 0.45)) !important;
}

.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu {
    min-width: 13.5rem !important;
    padding: 0.5rem !important;
    margin-top: 0.5rem !important;
    border-radius: 0.85rem !important;
    background-color: var(--uploaded-surface) !important;
    border: 1px solid var(--uploaded-border) !important;
    color: var(--uploaded-text) !important;
    box-shadow: 0 18px 40px -12px rgba(0, 0, 0, 0.25) !important;
    z-index: 1080 !important;
    overflow: hidden !important;
}

.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu .dropdown-item,
.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu > a,
.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu .nav-link,
.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu .nav-link.active {
    display: block !important;
    width: 100% !important;
    padding: 0.55rem 0.95rem !important;
    margin: 0 !important;
    border-radius: 0.55rem !important;
    background-color: transparent !important;
    background-image: none !important;
    box-shadow: none !important;
    border: 0 !important;
    font-size: 0.9rem !important;
    font-weight: 500 !important;
    line-height: 1.4 !important;
    text-align: left !important;
    white-space: nowrap !important;
    color: var(--uploaded-text) !important;
    opacity: 1 !important;
    visibility: visible !important;
    transition: background-color 0.18s ease, color 0.18s ease !important;
}

.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu .dropdown-item:hover,
.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu > a:hover,
.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu .nav-link:hover,
.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu .dropdown-item.active,
.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu > a.active,
.theme-{$themeKey} .custom-uploaded-theme .dropdown-menu .nav-link.active {
    background-color: rgba(var(--theme-primary-rgb), 0.14) !important;
    color: var(--uploaded-accent-ink, var(--theme-primary, {$accent})) !important;
    font-weight: 600 !important;
}

/* Balanced FAQs & Accordions Across Dark and Light Mode (Material Palette Synced) */
.theme-{$themeKey} .custom-uploaded-theme .accordion-item,
.theme-{$themeKey} .custom-uploaded-theme details.faq-item,
.theme-{$themeKey} .custom-uploaded-theme details,
.theme-{$themeKey} .custom-uploaded-theme .faq-item,
.theme-{$themeKey} .custom-uploaded-theme .faq-card {
    background-color: var(--uploaded-surface) !important;
    border: 1px solid var(--uploaded-border) !important;
    color: var(--uploaded-text) !important;
    border-radius: 1rem !important;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
}

.theme-{$themeKey} .custom-uploaded-theme .accordion-item:has(.accordion-button:not(.collapsed)),
.theme-{$themeKey} .custom-uploaded-theme details[open],
.theme-{$themeKey} .custom-uploaded-theme .faq-item.active,
.theme-{$themeKey} .custom-uploaded-theme .faq-card.active {
    border-color: color-mix(in srgb, var(--theme-primary, {$accent}) 55%, var(--uploaded-border)) !important;
    box-shadow: 0 12px 28px -12px var(--theme-primary-glow, rgba(56, 189, 248, 0.28)) !important;
}

.theme-{$themeKey} .custom-uploaded-theme .accordion-button,
.theme-{$themeKey} .custom-uploaded-theme .accordion-button.collapsed,
.theme-{$themeKey} .custom-uploaded-theme summary,
.theme-{$themeKey} .custom-uploaded-theme .faq-question,
.theme-{$themeKey} .custom-uploaded-theme .faq-header {
    background-color: var(--uploaded-surface) !important;
    color: var(--uploaded-text) !important;
    border: none !important;
    box-shadow: none !important;
    font-weight: 700;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.theme-{$themeKey} .custom-uploaded-theme .accordion-button:not(.collapsed),
.theme-{$themeKey} .custom-uploaded-theme details[open] > summary,
.theme-{$themeKey} .custom-uploaded-theme .faq-item.active .faq-question,
.theme-{$themeKey} .custom-uploaded-theme .faq-card.active .faq-header {
    background-color: color-mix(in srgb, var(--uploaded-surface) 88%, var(--theme-primary, {$accent}) 12%) !important;
    color: var(--uploaded-text) !important;
    border-bottom: 1px solid var(--uploaded-border) !important;
    box-shadow: none !important;
}

.theme-{$themeKey} .custom-uploaded-theme .accordion-button:hover,
.theme-{$themeKey} .custom-uploaded-theme summary:hover,
.theme-{$themeKey} .custom-uploaded-theme .faq-question:hover {
    background-color: color-mix(in srgb, var(--uploaded-surface) 92%, var(--theme-primary, {$accent}) 8%) !important;
    color: var(--uploaded-text) !important;
}

.theme-{$themeKey} .custom-uploaded-theme .accordion-button svg,
.theme-{$themeKey} .custom-uploaded-theme .accordion-button i,
.theme-{$themeKey} .custom-uploaded-theme summary svg,
.theme-{$themeKey} .custom-uploaded-theme .faq-question svg,
.theme-{$themeKey} .custom-uploaded-theme .faq-toggle {
    color: var(--uploaded-accent-ink, var(--theme-primary, {$accent})) !important;
    flex-shrink: 0;
}

html.dark .theme-{$themeKey} .custom-uploaded-theme .accordion-button::after,
[color-scheme="dark"] .theme-{$themeKey} .custom-uploaded-theme .accordion-button::after {
    filter: brightness(0) invert(1) opacity(0.85);
}

html.light .theme-{$themeKey} .custom-uploaded-theme .accordion-button::after,
[color-scheme="light"] .theme-{$themeKey} .custom-uploaded-theme .accordion-button::after {
    filter: none;
}

.theme-{$themeKey} .custom-uploaded-theme .accordion-collapse,
.theme-{$themeKey} .custom-uploaded-theme .accordion-collapse.collapse,
.theme-{$themeKey} .custom-uploaded-theme .accordion-collapse.collapse.show,
.theme-{$themeKey} .custom-uploaded-theme .accordion-collapse.collapsing,
.theme-{$themeKey} .custom-uploaded-theme .collapse.show,
.theme-{$themeKey} .custom-uploaded-theme .accordion-body,
.theme-{$themeKey} .custom-uploaded-theme .faq-answer,
.theme-{$themeKey} .custom-uploaded-theme .faq-body,
.theme-{$themeKey} .custom-uploaded-theme details[open] > *:not(summary) {
    visibility: visible !important;
    opacity: 1 !important;
    background-color: var(--uploaded-surface) !important;
    color: color-mix(in srgb, var(--uploaded-text) 88%, var(--uploaded-muted)) !important;
}

.theme-{$themeKey} .custom-uploaded-theme .accordion-body *,
.theme-{$themeKey} .custom-uploaded-theme .faq-answer *,
.theme-{$themeKey} .custom-uploaded-theme .faq-body *,
.theme-{$themeKey} .custom-uploaded-theme details[open] > p {
    visibility: visible !important;
    color: inherit !important;
}

.theme-{$themeKey} .custom-uploaded-theme .accordion-body strong,
.theme-{$themeKey} .custom-uploaded-theme .faq-answer strong,
.theme-{$themeKey} .custom-uploaded-theme .faq-body strong {
    color: var(--uploaded-text) !important;
}

/* Material Palette Accent Text, Menu Links, Buttons & Hover Effects */
.theme-{$themeKey} .text-primary,
.theme-{$themeKey} .custom-theme-accent,
.theme-{$themeKey} .navbar-brand i,
.theme-{$themeKey} .navbar-brand svg {
    color: var(--uploaded-accent-ink, var(--theme-primary, {$accent})) !important;
}

.theme-{$themeKey} .bg-primary,
.theme-{$themeKey} .border-primary {
    border-color: var(--theme-primary, {$accent}) !important;
}

.theme-{$themeKey} .bg-primary,
.theme-{$themeKey} .btn-primary,
.theme-{$themeKey} .custom-theme-btn,
.theme-{$themeKey} #backToTop,
.theme-{$themeKey} .back-to-top {
    background-color: var(--theme-primary, {$accent}) !important;
    border-color: var(--theme-primary, {$accent}) !important;
    color: var(--theme-on-primary, var(--uploaded-on-accent, {$onAccent})) !important;
    transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
}

.theme-{$themeKey} .btn-primary:hover,
.theme-{$themeKey} .custom-theme-btn:hover,
.theme-{$themeKey} #backToTop:hover,
.theme-{$themeKey} .back-to-top:hover {
    background-color: color-mix(in srgb, var(--theme-primary, {$accent}) 84%, #0f172a) !important;
    border-color: var(--theme-primary, {$accent}) !important;
    color: var(--theme-on-primary, var(--uploaded-on-accent, {$onAccent})) !important;
    box-shadow: 0 12px 26px -6px var(--theme-primary-glow, rgba(56, 189, 248, 0.45)) !important;
}

.theme-{$themeKey} .btn-outline-primary {
    border-color: var(--theme-primary, {$accent}) !important;
    color: var(--uploaded-accent-ink, var(--theme-primary, {$accent})) !important;
    background-color: transparent !important;
    transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
}

.theme-{$themeKey} .btn-outline-primary:hover {
    background-color: var(--theme-primary, {$accent}) !important;
    border-color: var(--theme-primary, {$accent}) !important;
    color: var(--theme-on-primary, var(--uploaded-on-accent, {$onAccent})) !important;
    box-shadow: 0 10px 24px -6px var(--theme-primary-glow, rgba(56, 189, 248, 0.4)) !important;
}

.theme-{$themeKey} nav a:hover,
.theme-{$themeKey} .navbar-nav .nav-link:hover,
.theme-{$themeKey} .navbar-nav .nav-link.active,
.theme-{$themeKey} header nav a.nav-link-active,
.theme-{$themeKey} a:not(.btn):not(.btn-primary):not(.btn-outline-primary):not(.custom-theme-btn):hover {
    color: var(--uploaded-accent-ink, var(--theme-primary, {$accent})) !important;
}

.theme-{$themeKey} .card,
.theme-{$themeKey} .custom-theme-surface,
.theme-{$themeKey} .custom-uploaded-theme .border.rounded {
    transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease, color 0.25s ease;
}

.theme-{$themeKey} .card:hover,
.theme-{$themeKey} .custom-theme-surface:hover,
.theme-{$themeKey} .custom-uploaded-theme .border.rounded:hover {
    border-color: color-mix(in srgb, var(--theme-primary, {$accent}) 55%, transparent) !important;
    box-shadow: 0 16px 34px -10px var(--theme-primary-glow, rgba(56, 189, 248, 0.28)) !important;
}

/* Prevent Tailwind v4 .collapse { visibility: collapse; } from hiding Bootstrap / custom navbars & accordions */
.theme-{$themeKey} .navbar-collapse,
.theme-{$themeKey} .navbar-collapse.collapse,
.theme-{$themeKey} .accordion-collapse,
.theme-{$themeKey} .accordion-collapse.collapse,
.theme-{$themeKey} .accordion-collapse.collapse.show,
.theme-{$themeKey} .collapse.show,
.theme-{$themeKey} nav.navbar,
.theme-{$themeKey} nav.navbar .navbar-nav,
.theme-{$themeKey} header nav,
.theme-{$themeKey} header nav ul {
    visibility: visible !important;
}

/* Prevent Tailwind v4 preflight svg { display: block; } from breaking inline React-Icon SVGs */
.theme-{$themeKey} .custom-uploaded-theme svg.react-icon-svg,
.theme-{$themeKey} svg.react-icon-svg {
    display: inline-block;
    width: 1em;
    height: 1em;
    vertical-align: -0.125em;
    flex-shrink: 0;
}

/* Guarantee static template spinners never lock the page and fallback pages clear fixed headers */
.theme-{$themeKey} #spinner:not(.keep),
.theme-{$themeKey} #preloader:not(.keep) {
    display: none !important;
}

.theme-{$themeKey} .custom-theme-fallback-page {
    padding-top: 5.5rem;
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

<header id="mainHeader" class="sticky top-0 z-40 border-b backdrop-blur-md" style="background-color: var(--uploaded-surface, #0f172a); border-color: var(--uploaded-border, rgba(255,255,255,0.12)); color: var(--uploaded-text, #f8fafc);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-base sm:text-lg tracking-tight min-w-0" style="color: var(--uploaded-text, #f8fafc);">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-black shrink-0" style="background: var(--theme-primary); color: var(--theme-on-primary);">
                {{ strtoupper(substr($brandName, 0, 1)) }}
            </span>
            <span class="truncate">{{ $brandName }}</span>
        </a>

        <nav class="hidden lg:flex items-center gap-6 text-xs font-semibold uppercase tracking-wider">
            @foreach($navLinks as $link)
                <a href="{{ $link['url'] }}" class="transition-colors {{ $link['active'] ? 'nav-link-active text-[var(--theme-primary)] font-bold' : 'hover:text-[var(--theme-primary)]' }}" style="{{ $link['active'] ? '' : 'color: var(--uploaded-muted, #94a3b8);' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('contact') }}" class="desktop-header-cta hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider custom-theme-btn">
                <span>Contact</span>
                <span>&rarr;</span>
            </a>
            <button id="customThemeMobileToggle" type="button" class="lg:hidden w-9 h-9 rounded-xl border flex items-center justify-center cursor-pointer" style="border-color: var(--uploaded-border, rgba(255,255,255,0.15)); color: var(--uploaded-text, #f8fafc);" title="Toggle Menu">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    <div id="customThemeMobileMenu" class="hidden lg:hidden px-4 pt-3 pb-4 border-t space-y-1.5" style="border-color: var(--uploaded-border, rgba(255,255,255,0.12)); background-color: var(--uploaded-surface, #0f172a);">
        <div class="mobile-menu-actions sm:hidden">
            <a href="{{ route('contact') }}" class="mobile-menu-cta rounded-xl"><span>Contact</span><span>&rarr;</span></a>
            <a href="{{ route('cv.download') }}" download class="mobile-menu-cv rounded-xl"><span>Download CV</span><span>&#8595;</span></a>
        </div>
        @foreach($navLinks as $link)
            <a href="{{ $link['url'] }}" class="block px-3.5 py-2 rounded-xl text-xs font-semibold {{ $link['active'] ? 'bg-[var(--theme-primary)]/15 text-[var(--theme-primary)] font-bold' : '' }}" style="{{ $link['active'] ? '' : 'color: var(--uploaded-text, #f8fafc);' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
        @auth
            @if(auth()->user()->isAdmin())
                <div class="pt-3 border-t mt-2" style="border-color: var(--uploaded-border, rgba(255,255,255,0.12));">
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
<footer class="custom-theme-fallback-footer border-t py-10 mt-16" style="background-color: var(--uploaded-surface, #0f172a); border-color: var(--uploaded-border, rgba(255,255,255,0.12)); color: var(--uploaded-muted, #94a3b8);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pr-16 sm:pr-24 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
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
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight leading-tight" style="color: var(--uploaded-text);">
                {{ $settings['hero_title_line1'] ?? ($settings['site_name'] ?? 'Creative Studio') }}
                <span class="block custom-theme-accent">{{ $settings['hero_title_line2'] ?? 'Digital Craftsmanship' }}</span>
            </h1>
            <p class="text-sm sm:text-base custom-theme-muted max-w-2xl leading-relaxed">{{ $settings['about_description'] ?? ($settings['hero_subtitle'] ?? '') }}</p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider custom-theme-btn">{{ $settings['hero_cta_text'] ?? 'Start a Project' }} &rarr;</a>
                <a href="{{ route('portfolio') }}" class="px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider border hover:border-[var(--theme-primary)]" style="border-color: var(--uploaded-border); color: var(--uploaded-text);">{{ $settings['hero_cta2_text'] ?? 'View Portfolio' }}</a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <div class="rounded-3xl overflow-hidden border custom-theme-surface aspect-[4/3] shadow-xl">
                @if(!empty($settings['hero_image']))
                    <img src="{{ str_starts_with($settings['hero_image'], 'http') ? $settings['hero_image'] : asset($settings['hero_image']) }}" alt="{{ $settings['site_name'] ?? 'Portfolio' }}" class="w-full h-full object-cover">
                @endif
            </div>
        </div>
    </div>
</section>
<section class="py-16 border-t" style="border-color: var(--uploaded-border);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold" style="color: var(--uploaded-text);">{{ $settings['portfolio_title'] ?? 'Featured Works' }}</h2>
            <a href="{{ route('portfolio') }}" class="text-xs font-mono font-bold custom-theme-accent hover:underline">All Projects &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects->take(6) as $proj)
                <div class="rounded-2xl overflow-hidden border custom-theme-surface p-5 space-y-3 shadow-sm">
                    <span class="text-[10px] font-mono font-bold uppercase custom-theme-accent">{{ $proj->category ?? 'Project' }}</span>
                    <h3 class="text-lg font-bold" style="color: var(--uploaded-text);">{{ $proj->title }}</h3>
                    <p class="text-xs custom-theme-muted line-clamp-3">{{ $proj->description ?? $proj->subtitle }}</p>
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
            <h1 class="text-3xl sm:text-5xl font-black" style="color: var(--uploaded-text);">{{ $settings['about_heading'] ?? ($settings['site_name'] ?? 'About & Experience') }}</h1>
            <p class="text-sm sm:text-base custom-theme-muted max-w-3xl leading-relaxed">{{ $settings['about_description'] ?? '' }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 rounded-2xl border custom-theme-surface space-y-4">
                <h2 class="text-lg font-bold" style="color: var(--uploaded-text);">Work Experience</h2>
                @foreach($resumeExperience as $exp)
                    <div class="border-l-2 pl-4 border-[var(--theme-primary)] space-y-1">
                        <div class="text-xs font-mono custom-theme-accent">{{ $exp->period ?? '' }}</div>
                        <div class="text-sm font-bold" style="color: var(--uploaded-text);">{{ $exp->title }}</div>
                        <div class="text-xs custom-theme-muted">{{ $exp->subtitle ?? $exp->organization ?? '' }}</div>
                    </div>
                @endforeach
            </div>
            <div class="p-6 rounded-2xl border custom-theme-surface space-y-4">
                <h2 class="text-lg font-bold" style="color: var(--uploaded-text);">Core Skills</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($skills as $skill)
                        <span class="px-3 py-1.5 rounded-xl text-xs font-semibold border" style="border-color: var(--uploaded-border); color: var(--uploaded-text);">{{ $skill->name }}</span>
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
            <h1 class="text-3xl sm:text-5xl font-black mt-2" style="color: var(--uploaded-text);">{{ $settings['portfolio_title'] ?? 'Portfolio Projects' }}</h1>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($projects as $proj)
                @php $pImg = $proj->image_url ?? ($proj->image ?? ''); @endphp
                <div class="rounded-2xl overflow-hidden border custom-theme-surface flex flex-col justify-between">
                    @if(!empty($pImg))
                        <img src="{{ str_starts_with($pImg, 'http') ? $pImg : asset($pImg) }}" alt="{{ $proj->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-5 space-y-2">
                        <span class="text-[10px] font-mono font-bold uppercase custom-theme-accent">{{ $proj->category ?? 'Project' }}</span>
                        <h3 class="text-lg font-bold" style="color: var(--uploaded-text);">{{ $proj->title }}</h3>
                        <p class="text-xs custom-theme-muted">{{ $proj->description ?? $proj->subtitle }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-sm custom-theme-muted">No projects published yet.</div>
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
            <h1 class="text-3xl sm:text-5xl font-black mt-2" style="color: var(--uploaded-text);">Gallery Showcase</h1>
            <div class="flex flex-wrap items-center gap-2.5 pt-6">
                <button type="button" onclick="filterCustomGallery('all')" data-cat="all" class="theme-filter-btn is-active px-4 py-2 rounded-xl text-xs font-mono uppercase cursor-pointer">All ({{ $galleries->count() }})</button>
                @foreach($categories as $category)
                    <button type="button" onclick="filterCustomGallery('{{ addslashes($category) }}')" data-cat="{{ $category }}" class="theme-filter-btn px-4 py-2 rounded-xl text-xs font-mono uppercase cursor-pointer">{{ $category }}</button>
                @endforeach
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($galleries as $item)
                <a href="{{ $item->image_url }}" data-category="{{ $item->category }}" class="custom-gallery-item rounded-2xl overflow-hidden border custom-theme-surface block" data-lightbox="custom-gallery" data-title="{{ $item->title }}">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-52 object-cover">
                    <div class="p-3.5 text-sm font-bold" style="color: var(--uploaded-text);">{{ $item->title }}</div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-sm custom-theme-muted">No gallery items available.</div>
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
            <h1 class="text-3xl sm:text-5xl font-black mt-2" style="color: var(--uploaded-text);">{{ $settings['blog_title'] ?? 'Latest Articles' }}</h1>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($blogPosts as $post)
                <a href="{{ route('blog.detail', $post->slug) }}" class="rounded-2xl overflow-hidden border custom-theme-surface p-5 space-y-3 block hover:border-[var(--theme-primary)] transition-colors">
                    @if(!empty($post->image))
                        <img src="{{ str_starts_with($post->image, 'http') ? $post->image : asset($post->image) }}" alt="{{ $post->title }}" class="w-full h-44 object-cover rounded-xl">
                    @endif
                    <span class="text-[10px] font-mono font-bold uppercase custom-theme-accent">{{ $post->category ?? 'Article' }}</span>
                    <h2 class="text-lg font-bold" style="color: var(--uploaded-text);">{{ $post->title }}</h2>
                    <p class="text-xs custom-theme-muted line-clamp-3">{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-sm custom-theme-muted">No articles published yet.</div>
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
            <h1 class="text-3xl sm:text-5xl font-black leading-tight" style="color: var(--uploaded-text);">{{ $post->title }}</h1>
            <p class="text-xs font-mono custom-theme-muted">{{ $post->published_at ?? $post->date ?? '' }} &bull; By {{ $post->author ?? 'Author' }}</p>
        </div>
        @if(!empty($post->image))
            <img src="{{ str_starts_with($post->image, 'http') ? $post->image : asset($post->image) }}" alt="{{ $post->title }}" class="w-full rounded-2xl max-h-[460px] object-cover">
        @endif
        <div class="prose max-w-none leading-relaxed" style="color: var(--uploaded-text);">{!! $post->content ?? $post->excerpt !!}</div>
    </div>
</section>
HTML,
            'faq' => <<<'HTML'
<section class="py-16 sm:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-xs font-mono font-bold uppercase tracking-widest custom-theme-accent">// FREQUENTLY ASKED QUESTIONS</span>
            <h1 class="text-3xl sm:text-5xl font-black mt-2" style="color: var(--uploaded-text);">Help &amp; FAQ</h1>
        </div>
        <div class="space-y-4">
            @forelse($faqs as $idx => $faq)
                <details class="faq-item rounded-2xl border overflow-hidden group transition-colors"
                    style="background-color: var(--uploaded-surface); border-color: var(--uploaded-border); color: var(--uploaded-text);"
                    {{ $idx === 0 ? 'open' : '' }}>
                    <summary class="faq-question px-6 py-4 font-bold text-sm sm:text-base cursor-pointer flex items-center justify-between gap-4 list-none"
                        style="color: var(--uploaded-text);">
                        <span>{{ $faq->question }}</span>
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-200 group-open:rotate-180"
                            style="color: var(--uploaded-accent-ink, var(--theme-primary));"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="faq-answer px-6 py-4 text-xs sm:text-sm leading-relaxed border-t"
                        style="background-color: var(--uploaded-surface); border-color: var(--uploaded-border); color: var(--uploaded-muted);">
                        {{ $faq->answer }}
                    </div>
                </details>
            @empty
                <div class="py-12 text-center text-sm custom-theme-muted">No FAQs available.</div>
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
            <h1 class="text-3xl sm:text-5xl font-black mt-2" style="color: var(--uploaded-text);">{{ $settings['contact_title'] ?? 'Contact Me' }}</h1>
            <p class="text-sm custom-theme-muted mt-2">{{ $settings['contact_subtitle'] ?? '' }}</p>
        </div>
        <div id="contactFeedback" class="hidden"></div>
        <form id="contactForm" action="{{ route('contact.submit') }}" method="POST" class="p-6 sm:p-8 rounded-3xl border custom-theme-surface space-y-5 shadow-lg">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <input type="text" name="name" required placeholder="Your Full Name *" class="w-full px-4 py-3 rounded-xl border custom-theme-input text-sm focus:outline-none">
                <input type="email" name="email" required placeholder="Your Email Address *" class="w-full px-4 py-3 rounded-xl border custom-theme-input text-sm focus:outline-none">
            </div>
            <input type="text" name="subject" placeholder="Subject" class="w-full px-4 py-3 rounded-xl border custom-theme-input text-sm focus:outline-none">
            <textarea name="message" required rows="5" placeholder="Your Message *" class="w-full px-4 py-3 rounded-xl border custom-theme-input text-sm focus:outline-none"></textarea>
            <button type="submit" class="px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider custom-theme-btn cursor-pointer">Send Message &rarr;</button>
        </form>
    </div>
</section>
HTML,
            default => '',
        };

        $body = str_replace('__TITLE__', e($title), $body);

        return "@extends('frontend.layouts.frontend')\n\n@section('content')\n<div class=\"custom-theme-fallback-page min-h-screen\" style=\"background-color: var(--uploaded-bg, #09101d); color: var(--uploaded-text, #f8fafc);\">\n{$headerInclude}\n{$body}\n{$footerInclude}\n</div>\n@endsection\n";
    }

    private function buildRuntimeGuardJs(string $themeKey): string
    {
        return <<<JS
/* Safe Runtime Guard for {$themeKey} */
(function () {
    if (typeof window.WOW === 'undefined') {
        window.WOW = function () {
            return { init: function () {} };
        };
    }
    if (window.jQuery && !window.jQuery.fn.counterUp) {
        window.jQuery.fn.counterUp = function () { return this; };
    }
    document.addEventListener('DOMContentLoaded', function () {
        var spinner = document.getElementById('spinner');
        if (spinner) {
            spinner.classList.remove('show');
            spinner.style.display = 'none';
        }
    });
    // Swap broken or missing images cleanly to the configured Settings placeholder image
    document.addEventListener('error', function (event) {
        var target = event && event.target;
        if (target && target.tagName === 'IMG' && window.__SITE_PLACEHOLDER__ && target.dataset.placeholderApplied !== '1') {
            target.dataset.placeholderApplied = '1';
            target.src = window.__SITE_PLACEHOLDER__;
        }
    }, true);
})();
JS;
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
     * Auto-analyze accent color, background color, surface, text color (YIQ contrast verified),
     * swatches, palette label, and description across all HTML & CSS files in the theme archive.
     *
     * @param array<string, mixed> $manifest
     * @return array{
     *     accent:string,
     *     on_accent:string,
     *     bg_color:string,
     *     surface_color:string,
     *     text_color:string,
     *     muted_text_color:string,
     *     border_color:string,
     *     input_bg:string,
     *     active_bg:string,
     *     is_dark:bool,
     *     contrast_adjusted:bool,
     *     description:string,
     *     fallback_description:string,
     *     swatches:array<int,string>,
     *     palette_name:string
     * }
     */
    private function analyzeThemeAppearance(string $sourceRoot, string $title, array $manifest): array
    {
        $savedColors = is_array($manifest['color_config'] ?? null) ? $manifest['color_config'] : [];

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

        $bodyClasses = '';
        $inlineBodyBg = '';
        $inlineBodyText = '';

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
            if ($bodyClasses === '' && preg_match('/<body\b([^>]*)>/is', $html, $bTag)) {
                if (preg_match('/\bclass\s*=\s*(["\'])(.*?)\1/is', $bTag[1], $cMatch)) {
                    $bodyClasses = strtolower(trim($cMatch[2]));
                }
                if (preg_match('/\bstyle\s*=\s*(["\'])(.*?)\1/is', $bTag[1], $sMatch)) {
                    if (preg_match('/background(?:-color)?\s*:\s*(#[0-9a-f]{3,6})\b/i', $sMatch[2], $ib)) {
                        $inlineBodyBg = $this->expandShortHex($ib[1]);
                    }
                    if (preg_match('/(?:^|;)\s*color\s*:\s*(#[0-9a-f]{3,6})\b/i', $sMatch[2], $it)) {
                        $inlineBodyText = $this->expandShortHex($it[1]);
                    }
                }
            }
            $headStyle = $this->extractHeadInlineStyles($html);
            if ($headStyle !== '') {
                $themeCssPool[] = $headStyle;
            }
        }

        $themeCssBlob = implode("\n", $themeCssPool);
        $primaryCssBlob = $themeCssBlob . "\n" . implode("\n", $fallbackCssPool);

        if ($accent === '') {
            if (preg_match('/--(?:theme-primary|bs-primary|primary-color|primary|accent-color|accent|brand-color|brand|main-color|color-primary)\s*:\s*(#[0-9a-f]{3,6})\b/i', $themeCssBlob, $m)) {
                $accent = $this->normalizeHexColor($this->expandShortHex($m[1]));
            } elseif (preg_match('/--(?:bs-primary|primary|accent)\s*:\s*(#[0-9a-f]{3,6})\b/i', $primaryCssBlob, $m)) {
                $accent = $this->normalizeHexColor($this->expandShortHex($m[1]));
            }
        }

        if ($accent === '' && preg_match_all('/#([0-9a-f]{6})\b/i', $themeCssBlob, $hexMatches)) {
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

        // Detect theme canvas background color (manifest -> body CSS -> :root vars -> body class -> default)
        $bgColor = '';
        if (! empty($savedColors['bg_color']) && preg_match('/^#[0-9a-f]{6}$/i', (string) $savedColors['bg_color'])) {
            $bgColor = strtolower((string) $savedColors['bg_color']);
        } elseif ($inlineBodyBg !== '') {
            $bgColor = $inlineBodyBg;
        } elseif (preg_match('/(?:^|[}\s])body\s*\{[^}]*background(?:-color)?\s*:\s*(#[0-9a-f]{3,6})\b/is', $themeCssBlob, $bCssBg)) {
            $bgColor = $this->expandShortHex($bCssBg[1]);
        } elseif (preg_match('/--(?:body-bg|bs-body-bg|theme-bg|bg-color|background|bg)\s*:\s*(#[0-9a-f]{3,6})\b/i', $themeCssBlob, $bgVar)) {
            $bgColor = $this->expandShortHex($bgVar[1]);
        } elseif (preg_match('/\b(?:bg-light|bg-white|theme-light|light-mode)\b/', $bodyClasses)) {
            $bgColor = '#f8fafc';
        } elseif (preg_match('/\b(?:bg-dark|bg-black|theme-dark|dark-mode)\b/', $bodyClasses)) {
            $bgColor = '#09101d';
        } else {
            $bgColor = '#09101d';
        }

        $isDark = $this->calculateYiq($bgColor) < 128;

        // Detect theme foreground text color & verify WCAG/YIQ contrast against background
        $candidateText = '';
        if (! empty($savedColors['text_color']) && preg_match('/^#[0-9a-f]{6}$/i', (string) $savedColors['text_color'])) {
            $candidateText = strtolower((string) $savedColors['text_color']);
        } elseif ($inlineBodyText !== '') {
            $candidateText = $inlineBodyText;
        } elseif (preg_match('/(?:^|[}\s])body\s*\{[^}]*(?:^|;|\s)color\s*:\s*(#[0-9a-f]{3,6})\b/is', $themeCssBlob, $bCssTxt)) {
            $candidateText = $this->expandShortHex($bCssTxt[1]);
        } elseif (preg_match('/--(?:body-color|bs-body-color|text-color|foreground|text)\s*:\s*(#[0-9a-f]{3,6})\b/i', $themeCssBlob, $txtVar)) {
            $candidateText = $this->expandShortHex($txtVar[1]);
        } else {
            $candidateText = $isDark ? '#f8fafc' : '#0f172a';
        }

        [$textColor, $contrastAdjusted] = $this->ensureReadableTextHex($bgColor, $candidateText);

        // Extract card surface color or compute harmonious tinted surface
        $surfaceColor = '';
        if (preg_match('/--(?:surface|card-bg|bs-card-bg|panel-bg)\s*:\s*(#[0-9a-f]{3,6})\b/i', $themeCssBlob, $surfVar)) {
            $candidateSurface = $this->expandShortHex($surfVar[1]);
            if (abs($this->calculateYiq($candidateSurface) - $this->calculateYiq($textColor)) >= 85) {
                $surfaceColor = $candidateSurface;
            }
        }
        if ($surfaceColor === '') {
            $surfaceColor = $this->adjustSurfaceHex($bgColor, $isDark);
        }

        $mutedTextColor = $isDark ? '#94a3b8' : '#475569';
        $borderColor = $isDark ? 'rgba(255, 255, 255, 0.14)' : 'rgba(15, 23, 42, 0.14)';
        $inputBg = $isDark ? 'rgba(0, 0, 0, 0.35)' : 'rgba(255, 255, 255, 0.92)';
        $onAccent = $this->calculateYiq($accent) >= 128 ? '#0f172a' : '#ffffff';
        $activeBg = $isDark ? $bgColor : '#0f172a';

        $fallbackDescription = "Auto-analyzed HTML theme package ({$title}).";
        $finalDescription = $metaDescription !== '' ? $metaDescription : $fallbackDescription;

        return [
            'accent' => $accent,
            'on_accent' => $onAccent,
            'bg_color' => $bgColor,
            'surface_color' => $surfaceColor,
            'text_color' => $textColor,
            'muted_text_color' => $mutedTextColor,
            'border_color' => $borderColor,
            'input_bg' => $inputBg,
            'active_bg' => $activeBg,
            'is_dark' => $isDark,
            'contrast_adjusted' => $contrastAdjusted,
            'description' => $finalDescription,
            'fallback_description' => $fallbackDescription,
            'swatches' => array_values(array_unique([$bgColor, $accent, $textColor])),
            'palette_name' => $isDark ? 'Auto-Analyzed Dark Palette' : 'Auto-Analyzed Light Palette',
        ];
    }

    /**
     * Check inline style background/text color contrast across uploaded HTML pages and auto-correct
     * unreadable inline combinations (e.g. light text on white card or dark text on dark section).
     *
     * @param array<string, mixed> $colorConfig
     */
    private function checkPageMarkupTextAndBgColors(string $html, array $colorConfig): string
    {
        $themeText = (string) ($colorConfig['text_color'] ?? '#f8fafc');

        return preg_replace_callback('/\bstyle\s*=\s*(["\'])(.*?)\1/is', function (array $m) use ($themeText) {
            $quote = $m[1];
            $style = $m[2];

            if (! preg_match('/background(?:-color)?\s*:\s*(#[0-9a-f]{3,6})\b/i', $style, $bgMatch)) {
                return $m[0];
            }

            $bgHex = $this->expandShortHex($bgMatch[1]);
            if (preg_match('/(?:^|;)\s*color\s*:\s*(#[0-9a-f]{3,6})\b/i', $style, $txtMatch)) {
                $origText = $this->expandShortHex($txtMatch[1]);
                [$safeText, $adjusted] = $this->ensureReadableTextHex($bgHex, $origText);
                if (! $adjusted) {
                    return $m[0];
                }

                $fixedStyle = preg_replace('/((?:^|;)\s*color\s*:\s*)(#[0-9a-f]{3,6})\b/i', '$1' . $safeText, $style, 1) ?? $style;
                return 'style=' . $quote . $fixedStyle . $quote;
            }

            // Inline style sets an explicit background hex without specifying text color: check against page text color
            [$safeText, $adjusted] = $this->ensureReadableTextHex($bgHex, $themeText);
            if (! $adjusted) {
                return $m[0];
            }

            $trimmedStyle = rtrim(trim($style), ';');
            $updatedStyle = ($trimmedStyle !== '' ? $trimmedStyle . '; ' : '') . "color: {$safeText};";

            return 'style=' . $quote . $updatedStyle . $quote;
        }, $html) ?? $html;
    }

    private function calculateYiq(string $hex): float
    {
        $normalized = ltrim($this->expandShortHex($hex), '#');
        if (strlen($normalized) !== 6 || ! preg_match('/^[0-9a-f]{6}$/i', $normalized)) {
            return 128.0;
        }

        $r = hexdec(substr($normalized, 0, 2));
        $g = hexdec(substr($normalized, 2, 2));
        $b = hexdec(substr($normalized, 4, 2));

        return (($r * 299) + ($g * 587) + ($b * 114)) / 1000.0;
    }

    /**
     * @return array{0:string,1:bool}
     */
    private function ensureReadableTextHex(string $bgHex, string $candidateTextHex): array
    {
        $bgYiq = $this->calculateYiq($bgHex);
        $textYiq = $this->calculateYiq($candidateTextHex);

        if (abs($bgYiq - $textYiq) >= 95.0) {
            return [strtolower($this->expandShortHex($candidateTextHex)), false];
        }

        return [$bgYiq < 128.0 ? '#f8fafc' : '#0f172a', true];
    }

    private function adjustSurfaceHex(string $bgHex, bool $isDark): string
    {
        $normalized = ltrim($this->expandShortHex($bgHex), '#');
        if (strlen($normalized) !== 6) {
            return $isDark ? '#111827' : '#ffffff';
        }

        $r = hexdec(substr($normalized, 0, 2));
        $g = hexdec(substr($normalized, 2, 2));
        $b = hexdec(substr($normalized, 4, 2));

        $delta = $isDark ? 14 : -8;
        $nr = max(0, min(255, $r + $delta));
        $ng = max(0, min(255, $g + $delta));
        $nb = max(0, min(255, $b + $delta));

        if (! $isDark && ($r + $g + $b) / 3 >= 248) {
            return '#ffffff';
        }

        return sprintf('#%02x%02x%02x', $nr, $ng, $nb);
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
