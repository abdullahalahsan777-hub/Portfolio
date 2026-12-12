<?php

namespace Tests\Feature;

use App\Jobs\ProcessDeleteThemeJob;
use App\Jobs\ProcessUploadedThemeJob;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Notification;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\ThemeContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;
use ZipArchive;

class ThemeUploadDownloadDeleteTest extends TestCase
{
    use RefreshDatabase;

    private string $testThemeKey = 'phpunit_sample_theme';

    private string $expectedSeederFile = 'database/seeders/PhpunitSampleThemeSeeder.php';

    protected function tearDown(): void
    {
        $this->cleanupThemeArtifacts($this->testThemeKey);
        parent::tearDown();
    }

    public function test_theme_upload_dispatches_background_queue_job_and_reports_jobs_status(): void
    {
        Queue::fake();

        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin-queue@example.com']);
        $zipFile = $this->createSampleHtmlThemeZip();

        $uploadRes = $this->actingAs($admin, 'admin')->post(route('admin.settings.theme.upload'), [
            'theme_zip' => $zipFile,
            'theme_title' => 'Queued Studio Theme',
            'theme_name' => $this->testThemeKey,
            'accent_color' => '#38bdf8',
        ]);

        $uploadRes->assertRedirect(route('admin.settings.theme'));
        $uploadRes->assertSessionHasNoErrors();

        Queue::assertPushed(ProcessUploadedThemeJob::class, function (ProcessUploadedThemeJob $job) {
            return ($job->meta['theme_name'] ?? '') === $this->testThemeKey;
        });

        $statusRes = $this->actingAs($admin, 'admin')->getJson(route('admin.settings.theme.jobsStatus'));
        $statusRes->assertOk();
        $statusRes->assertJsonFragment([
            'theme_key' => $this->testThemeKey,
            'status' => 'queued',
        ]);
    }

    public function test_admin_can_upload_analyze_seed_activate_download_and_delete_html_theme_package(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin-theme@example.com']);
        $zipFile = $this->createSampleHtmlThemeZip();

        // 1. Theme settings page renders Upload button & Download actions
        $settingsPage = $this->actingAs($admin, 'admin')->get(route('admin.settings.theme'));
        $settingsPage->assertOk();
        $settingsPage->assertSee('Upload Theme (.zip)');
        $settingsPage->assertSee(route('admin.settings.theme.download', 'developer'));

        // 2. Upload theme ZIP (executes ProcessUploadedThemeJob via sync test queue)
        $uploadRes = $this->actingAs($admin, 'admin')->post(route('admin.settings.theme.upload'), [
            'theme_zip' => $zipFile,
            'theme_title' => 'PHPUnit Sample Theme',
            'theme_name' => $this->testThemeKey,
            'accent_color' => '#38bdf8',
            'description' => 'Sample HTML theme test package.',
        ]);

        $uploadRes->assertRedirect(route('admin.settings.theme'));
        $uploadRes->assertSessionHasNoErrors();

        if (config('queue.default') !== 'sync') {
            $this->artisan('queue:work', ['--stop-when-empty' => true, '--tries' => 1])->assertExitCode(0);
        }

        $jobs = SiteSetting::getThemeUploadJobs();
        $latestJob = collect($jobs)->first();
        $this->assertSame('completed', $latestJob['status'] ?? null, json_encode($latestJob));

        // Verify all required views exist cleanly
        $viewRoot = resource_path("views/frontend/themes/{$this->testThemeKey}");
        $this->assertDirectoryExists($viewRoot);
        foreach ([
            'index.blade.php',
            'partials/header.blade.php',
            'partials/footer.blade.php',
            'pages/about.blade.php',
            'pages/blog.blade.php',
            'pages/blog-detail.blade.php',
            'pages/contact.blade.php',
            'pages/faq.blade.php',
            'pages/gallery.blade.php',
            'pages/portfolio.blade.php',
            'pages/services.blade.php',
        ] as $relView) {
            $this->assertFileExists("{$viewRoot}/{$relView}");
        }

        // Verify CSS & JS saved in resources/css/frontend/* and resources/js/frontend/* + public runtime files
        $this->assertFileExists(resource_path("css/frontend/{$this->testThemeKey}/style.css"));
        $this->assertFileExists(resource_path("css/frontend/{$this->testThemeKey}.css"));
        $this->assertFileExists(resource_path("js/frontend/{$this->testThemeKey}/main.js"));
        $this->assertFileExists(resource_path("js/frontend/{$this->testThemeKey}.js"));
        $this->assertFileExists(public_path("themes/{$this->testThemeKey}/css/style.css"));
        $this->assertFileExists(public_path("themes/{$this->testThemeKey}/js/main.js"));

        // Verify uploaded plugins were extracted by plugin name into public/assets/plugins/{plugin}
        $this->assertFileExists(public_path('assets/plugins/aos_motion/aos.css'));
        $this->assertFileExists(public_path('assets/plugins/aos_motion/aos.js'));
        $this->assertFileExists(public_path('assets/plugins/swiper_slider/swiper.min.js'));
        $this->assertDirectoryExists(public_path('assets/plugins/lightbox3'));

        // Verify HTML analysis generated PHP Seeder file and seeded documents into database
        $this->assertFileExists(base_path($this->expectedSeederFile));
        $seederPhp = File::get(base_path($this->expectedSeederFile));
        $this->assertStringContainsString('class PhpunitSampleThemeSeeder extends Seeder', $seederPhp);

        $this->assertGreaterThan(0, ThemeContent::where('theme', $this->testThemeKey)->count());
        $this->assertTrue(Slider::where('theme', $this->testThemeKey)->exists());
        $this->assertTrue(Service::where('theme', $this->testThemeKey)->exists());
        $this->assertTrue(Project::where('theme', $this->testThemeKey)->exists());
        $this->assertTrue(BlogPost::where('theme', $this->testThemeKey)->exists());
        $this->assertTrue(Faq::where('theme', $this->testThemeKey)->exists());
        $this->assertTrue(Gallery::where('theme', $this->testThemeKey)->exists());

        // Ensure raw PHP tags stripped from uploaded HTML and header partial extracted
        $indexContent = File::get("{$viewRoot}/index.blade.php");
        $headerContent = File::get("{$viewRoot}/partials/header.blade.php");
        $this->assertStringNotContainsString('<?php', $indexContent);
        $this->assertStringNotContainsString('unsafe', $indexContent);
        $this->assertStringContainsString('partials.header', $indexContent);
        $this->assertStringContainsString("route('about')", $headerContent);

        // Ensure temp uploaded/queued zip files were cleaned up
        foreach ([storage_path('app/tmp_themes'), storage_path('app/queued_themes')] as $tmpDir) {
            $leftovers = File::isDirectory($tmpDir)
                ? collect(File::files($tmpDir))->filter(fn ($f) => str_starts_with($f->getFilename(), 'upload_'))->count()
                : 0;
            $this->assertSame(0, $leftovers);
        }

        // 3. Activate the uploaded theme and verify frontend pages load
        $activateRes = $this->actingAs($admin, 'admin')->post(route('admin.settings.theme.update'), [
            'active_theme' => $this->testThemeKey,
            'theme_mode' => 'dark',
        ]);
        $activateRes->assertRedirect();
        $this->assertSame($this->testThemeKey, SiteSetting::getActiveTheme());

        foreach (['/', '/about', '/portfolio', '/gallery', '/blog', '/faq', '/contact', '/page/services'] as $url) {
            $res = $this->get($url);
            $res->assertOk();
            if ($url === '/') {
                $res->assertSee('assets/plugins/aos_motion/aos.css', false);
                $res->assertSee('assets/plugins/aos_motion/aos.js', false);
                $res->assertSee('assets/plugins/swiper_slider/swiper.min.js', false);
            }
        }

        // 4. Download both a default theme AND the newly uploaded theme (including its seeder)
        $this->assertZipExportValid($admin, 'developer', false);
        $this->assertZipExportValid($admin, $this->testThemeKey, true);

        // 5. Attempting to delete a built-in default theme fails and keeps files intact
        $defaultDeleteRes = $this->actingAs($admin, 'admin')->delete(route('admin.settings.theme.delete', 'developer'));
        $defaultDeleteRes->assertRedirect(route('admin.settings.theme'));
        $this->assertDirectoryExists(resource_path('views/frontend/themes/developer'));

        // 6. Deleting uploaded custom theme succeeds, removes files, folders, plugins, seeder, DB rows, and falls back active_theme safely
        $deleteRes = $this->actingAs($admin, 'admin')->delete(route('admin.settings.theme.delete', $this->testThemeKey));
        $deleteRes->assertRedirect(route('admin.settings.theme'));
        $this->assertDirectoryDoesNotExist($viewRoot);
        $this->assertDirectoryDoesNotExist(resource_path("css/frontend/{$this->testThemeKey}"));
        $this->assertDirectoryDoesNotExist(resource_path("js/frontend/{$this->testThemeKey}"));
        $this->assertDirectoryDoesNotExist(public_path("themes/{$this->testThemeKey}"));
        $this->assertDirectoryDoesNotExist(public_path("images/themes/{$this->testThemeKey}"));
        $this->assertFileDoesNotExist(resource_path("css/frontend/{$this->testThemeKey}.css"));
        $this->assertFileDoesNotExist(resource_path("js/frontend/{$this->testThemeKey}.js"));
        $this->assertDirectoryDoesNotExist(public_path('assets/plugins/aos_motion'));
        $this->assertDirectoryDoesNotExist(public_path('assets/plugins/swiper_slider'));
        $this->assertDirectoryExists(public_path('assets/plugins/lightbox3'));
        $this->assertFileDoesNotExist(base_path($this->expectedSeederFile));
        $this->assertSame(0, ThemeContent::where('theme', $this->testThemeKey)->count());
        $this->assertSame('developer', SiteSetting::getActiveTheme());
    }

    public function test_minimal_upload_with_only_name_and_zip_auto_analyzes_metadata_icons_plugins_and_menu(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin', 'email' => 'super-auto@example.com']);
        $autoKey = 'auto_menu_icons_theme';

        try {
            $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'auto_theme_' . Str::random(8) . '.zip';
            $zip = new ZipArchive();
            $zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

            // Real-world template pattern: href BEFORE rel="stylesheet", navbar outside <header>, collapse menu,
            // lib/ plugins, subdirectory about/index.html, SVG <use href="icons.svg#star">, no theme.json or accent passed
            $indexHtml = '<!DOCTYPE html><html><head><title>Auto Menu & Icons</title>'
                . '<meta name="description" content="Precision Bootstrap and FontAwesome studio template.">'
                . '<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">'
                . '<link href="lib/wow/animate.min.css" rel="stylesheet">'
                . '<style>.head-custom { letter-spacing: 0.02em; }</style>'
                . '</head><body>'
                . '<nav id="mainNav" class="navbar navbar-expand-lg fixed-top">'
                . '<a class="navbar-brand" href="/"><i class="fa-solid fa-code"></i> Brand</a>'
                . '<div class="collapse navbar-collapse" id="navMenu">'
                . '<a class="nav-link" href="#about">About Section</a>'
                . '<a class="nav-link" href="/about">About Page</a>'
                . '<a class="nav-link" href="contact/index.html">Contact</a>'
                . '</div></nav>'
                . '<main><section id="about"><h1><i class="fa-solid fa-bolt"></i> Auto Hero</h1>'
                . '<svg><use href="assets/icons.svg#star"></use></svg>'
                . '<div style="background-image: url(images/bg.png)"></div></section></main>'
                . '<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>'
                . '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>'
                . '<script src="lib/wow/wow.min.js"></script>'
                . '<script src="js/main.js"></script>'
                . '</body></html>';

            $zip->addFromString('pkg/index.html', $indexHtml);
            $zip->addFromString('pkg/about/index.html', '<!DOCTYPE html><html><body><nav id="mainNav" class="navbar"></nav><main><h1>About Directory Page</h1></main></body></html>');
            $zip->addFromString('pkg/contact/index.html', '<!DOCTYPE html><html><body><main><h1>Contact Us</h1></main></body></html>');
            $zip->addFromString('pkg/css/style.css', ':root { --primary: #e11d48; --dark: #111827; } body { color: #111; }');
            $zip->addFromString('pkg/js/main.js', 'console.log("loaded");');
            $zip->addFromString('pkg/assets/icons.svg', '<svg xmlns="http://www.w3.org/2000/svg"><symbol id="star"></symbol></svg>');
            $zip->addFromString('pkg/images/bg.png', 'PNG');
            $zip->addFromString('pkg/lib/wow/animate.min.css', '.wow { visibility: visible; }');
            $zip->addFromString('pkg/lib/wow/wow.min.js', 'window.WOW = function(){};');
            $zip->close();

            $zipUpload = new UploadedFile($tmpPath, 'pkg.zip', 'application/zip', null, true);

            // Upload ONLY theme_title and theme_zip (NO theme_name, accent_color, or description!)
            $res = $this->actingAs($admin, 'admin')->post(route('admin.settings.theme.upload'), [
                'theme_title' => 'Auto Menu Icons Theme',
                'theme_zip' => $zipUpload,
            ]);
            $res->assertRedirect(route('admin.settings.theme'));
            $res->assertSessionHasNoErrors();

            if (config('queue.default') !== 'sync') {
                $this->artisan('queue:work', ['--stop-when-empty' => true, '--tries' => 1])->assertExitCode(0);
            }

            $customThemes = SiteSetting::getCustomThemes();
            $this->assertArrayHasKey($autoKey, $customThemes);
            $meta = $customThemes[$autoKey];

            // Verify auto-analyzed accent color & description
            $this->assertSame('#e11d48', $meta['accent']);
            $this->assertStringContainsString('Precision Bootstrap and FontAwesome studio template.', strip_tags((string) $meta['description']));

            // Verify lib/ plugin installed into public/assets/plugins/wow
            $this->assertFileExists(public_path('assets/plugins/wow/animate.min.css'));
            $this->assertFileExists(public_path('assets/plugins/wow/wow.min.js'));

            // Verify subdirectory index.html mapped to about page & did NOT overwrite home index.blade.php
            $this->assertStringContainsString('Auto Hero', File::get(resource_path("views/frontend/themes/{$autoKey}/index.blade.php")));
            $this->assertStringContainsString('About Directory Page', File::get(resource_path("views/frontend/themes/{$autoKey}/pages/about.blade.php")));

            // Verify theme navbar extracted cleanly into partials/header without duplicate fallback #mainHeader
            $headerBlade = File::get(resource_path("views/frontend/themes/{$autoKey}/partials/header.blade.php"));
            $this->assertStringContainsString('id="mainNav"', $headerBlade);
            $this->assertStringContainsString("route('about')", $headerBlade);
            $this->assertStringContainsString("route('contact')", $headerBlade);
            $this->assertStringContainsString("route('home') . '#about'", $headerBlade);
            $this->assertStringNotContainsString('id="mainHeader"', $headerBlade);

            // Verify SVG sprite <use href> and inline style="url(...)" rewritten cleanly
            $indexBlade = File::get(resource_path("views/frontend/themes/{$autoKey}/index.blade.php"));
            $this->assertStringContainsString("{{ asset('themes/{$autoKey}/assets/icons.svg') }}#star", $indexBlade);
            $this->assertStringContainsString("url('/themes/{$autoKey}/assets/images/bg.png')", $indexBlade);
            // Duplicate jQuery stripped so frontend 3.7.1 + plugins survive
            $this->assertStringNotContainsString('jquery-3.4.1', $indexBlade);

            // Verify base CSS includes navbar-collapse visibility safeguard & inline head CSS extracted
            $baseCss = File::get(public_path("themes/{$autoKey}/css/{$autoKey}_theme_base.css"));
            $this->assertStringContainsString('.navbar-collapse', $baseCss);
            $this->assertStringContainsString('visibility: visible !important;', $baseCss);
            $this->assertFileExists(public_path("themes/{$autoKey}/css/{$autoKey}_inline_head.css"));

            // Verify FontAwesome CSS CDN, Bootstrap JS CDN, and wow plugin render on active frontend route
            $this->actingAs($admin, 'admin')->post(route('admin.settings.theme.update'), [
                'active_theme' => $autoKey,
                'theme_mode' => 'light',
            ])->assertRedirect();

            $homeHtml = $this->get('/');
            $homeHtml->assertOk();
            $homeHtml->assertSee('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css', false);
            $homeHtml->assertSee('https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js', false);
            $homeHtml->assertSee('assets/plugins/wow/animate.min.css', false);
            $homeHtml->assertSee('assets/plugins/wow/wow.min.js', false);

            // Clean delete removes everything including wow plugin
            $this->actingAs($admin, 'admin')->delete(route('admin.settings.theme.delete', $autoKey))->assertRedirect();
            $this->assertDirectoryDoesNotExist(public_path('assets/plugins/wow'));
        } finally {
            $this->cleanupThemeArtifacts($autoKey);
            foreach ([public_path('assets/plugins/wow'), base_path('database/seeders/AutoMenuIconsThemeThemeSeeder.php'), base_path('database/seeders/AutoMenuIconsThemeSeeder.php')] as $left) {
                if (File::isDirectory($left)) {
                    File::deleteDirectory($left);
                } elseif (File::exists($left)) {
                    File::delete($left);
                }
            }
        }
    }

    public function test_theme_delete_dispatches_background_queue_job(): void
    {
        $regularUser = User::factory()->create(['role' => 'user', 'email' => 'user-queue-del@example.com']);

        File::ensureDirectoryExists(resource_path("views/frontend/themes/{$this->testThemeKey}"));

        SiteSetting::registerCustomTheme($this->testThemeKey, [
            'name' => 'Queued Delete Theme',
            'uploaded_by' => $regularUser->id,
            'uploaded_by_role' => 'user',
            'uploaded_by_superadmin' => false,
        ]);

        Queue::fake();

        $res = $this->actingAs($regularUser)->delete(route('admin.settings.theme.delete', $this->testThemeKey));
        $res->assertRedirect(route('admin.settings.theme'));

        Queue::assertPushed(ProcessDeleteThemeJob::class, function (ProcessDeleteThemeJob $job) use ($regularUser) {
            return $job->themeKey === $this->testThemeKey && $job->userId === $regularUser->id;
        });

        $statusRes = $this->actingAs($regularUser)->getJson(route('admin.settings.theme.jobsStatus'));
        $statusRes->assertOk();
        $statusRes->assertJsonFragment([
            'action' => 'delete',
            'theme_key' => $this->testThemeKey,
            'status' => 'queued',
        ]);
    }

    public function test_permissions_superadmin_uploaded_theme_protection_and_part_by_part_notifications(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin', 'email' => 'super@example.com']);
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin@example.com']);
        $regularUser = User::factory()->create(['role' => 'user', 'email' => 'member@example.com']);

        $this->assertTrue($superadmin->isSuperAdmin());
        $this->assertFalse($admin->isSuperAdmin());
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($regularUser->isAdmin());

        // 1. Regular user can upload a theme and delete that non-superadmin theme
        $userUploadRes = $this->actingAs($regularUser)->post(route('admin.settings.theme.upload'), [
            'theme_zip' => $this->createSampleHtmlThemeZip(),
            'theme_title' => 'Community Theme',
            'theme_name' => $this->testThemeKey,
        ]);
        $userUploadRes->assertRedirect(route('admin.settings.theme'));
        $userUploadRes->assertSessionHasNoErrors();

        if (config('queue.default') !== 'sync') {
            $this->artisan('queue:work', ['--stop-when-empty' => true, '--tries' => 1])->assertExitCode(0);
        }

        $this->assertArrayHasKey($this->testThemeKey, SiteSetting::getCustomThemes());

        $userDeleteRes = $this->actingAs($regularUser)->delete(route('admin.settings.theme.delete', $this->testThemeKey));
        $userDeleteRes->assertRedirect(route('admin.settings.theme'));
        $this->assertArrayNotHasKey($this->testThemeKey, SiteSetting::getCustomThemes());

        // 2. Superadmin uploads a theme -> regular user & regular admin CANNOT delete it; only Superadmin can
        Notification::query()->delete();

        $superUploadRes = $this->actingAs($superadmin, 'admin')->post(route('admin.settings.theme.upload'), [
            'theme_zip' => $this->createSampleHtmlThemeZip(),
            'theme_title' => 'Executive Superadmin Theme',
            'theme_name' => $this->testThemeKey,
        ]);
        $superUploadRes->assertRedirect(route('admin.settings.theme'));

        if (config('queue.default') !== 'sync') {
            $this->artisan('queue:work', ['--stop-when-empty' => true, '--tries' => 1])->assertExitCode(0);
        }

        $this->actingAs($regularUser)
            ->delete(route('admin.settings.theme.delete', $this->testThemeKey))
            ->assertForbidden();
        $this->assertArrayHasKey($this->testThemeKey, SiteSetting::getCustomThemes());

        $this->actingAs($admin, 'admin')
            ->deleteJson(route('admin.settings.theme.delete', $this->testThemeKey))
            ->assertForbidden();
        $this->assertArrayHasKey($this->testThemeKey, SiteSetting::getCustomThemes());

        // Activate & download triggers admin notifications as well
        $this->actingAs($admin, 'admin')
            ->post(route('admin.settings.theme.update'), ['active_theme' => $this->testThemeKey, 'theme_mode' => 'dark'])
            ->assertRedirect();

        $downloadRes = $this->actingAs($regularUser)->get(route('admin.settings.theme.download', $this->testThemeKey));
        $downloadRes->assertOk();
        @unlink($downloadRes->getFile()->getPathname());

        // Superadmin deletes the superadmin-uploaded theme cleanly via background queue job
        $superDeleteRes = $this->actingAs($superadmin, 'admin')->delete(route('admin.settings.theme.delete', $this->testThemeKey));
        $superDeleteRes->assertRedirect(route('admin.settings.theme'));

        if (config('queue.default') !== 'sync') {
            $this->artisan('queue:work', ['--stop-when-empty' => true, '--tries' => 1])->assertExitCode(0);
        }

        $this->assertArrayNotHasKey($this->testThemeKey, SiteSetting::getCustomThemes());

        // 3. Verify BOTH Superadmin and Admin receive every part-by-part theme event notification
        $expectedEvents = [
            'upload.queued',
            'upload.extracted',
            'upload.seeded',
            'upload.completed',
            'delete.blocked',
            'theme.activated',
            'theme.downloaded',
            'delete.queued',
            'delete.files_removed',
            'delete.database_cleaned',
            'delete.completed',
        ];

        foreach ([$superadmin, $admin] as $recipient) {
            $eventsForRecipient = Notification::forUser($recipient)
                ->get()
                ->map(fn (Notification $n) => $n->data['event'] ?? null)
                ->filter()
                ->values()
                ->all();

            foreach ($expectedEvents as $expectedEvent) {
                $this->assertContains($expectedEvent, $eventsForRecipient, "Missing '{$expectedEvent}' for role {$recipient->role}");
            }
        }
    }

    private function assertZipExportValid(User $admin, string $themeKey, bool $expectSeeder): void
    {
        $downloadRes = $this->actingAs($admin, 'admin')->get(route('admin.settings.theme.download', $themeKey));
        $downloadRes->assertOk();

        $file = $downloadRes->getFile();
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($file->getPathname()) === true);

        $entries = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entries[] = $zip->getNameIndex($i);
        }
        $zip->close();

        $this->assertContains("views/frontend/themes/{$themeKey}/index.blade.php", $entries);
        $this->assertContains('theme.json', $entries);
        $this->assertTrue(collect($entries)->contains(fn ($e) => str_starts_with((string) $e, 'css/frontend/')));
        $this->assertTrue(collect($entries)->contains(fn ($e) => str_starts_with((string) $e, 'js/frontend/')));
        if ($expectSeeder) {
            $this->assertContains('seeders/PhpunitSampleThemeSeeder.php', $entries);
            $this->assertContains('plugins/aos_motion/aos.css', $entries);
            $this->assertContains('plugins/aos_motion/aos.js', $entries);
            $this->assertContains('plugins/swiper_slider/swiper.min.js', $entries);
        }

        @unlink($file->getPathname());
    }

    private function createSampleHtmlThemeZip(): UploadedFile
    {
        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sample_theme_' . Str::random(8) . '.zip';
        $zip = new ZipArchive();
        $zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $zip->addFromString('sample-html/index.html', '<!DOCTYPE html><html><head><title>Sample Studio</title><link rel="stylesheet" href="css/style.css"></head><body><header><a href="index.html">Brand</a><nav><a href="about.html">About</a></nav></header><main><h1>Hero Title</h1><p>Studio Hero Intro</p><a href="contact.html">Hire Me</a><?php echo "unsafe"; ?><img src="images/hero.png"></main><footer><p>Copyright Sample Studio</p></footer><script src="js/main.js"></script></body></html>');
        $zip->addFromString('sample-html/about.html', '<!DOCTYPE html><html><body><header></header><main><h1>About Sample</h1><p>Craft &amp; Engineering</p></main><footer></footer></body></html>');
        $zip->addFromString('sample-html/services.html', '<!DOCTYPE html><html><body><main><section id="services"><div><h3>Web Architecture</h3><p>Scalable apps.</p></div></section></main></body></html>');
        $zip->addFromString('sample-html/portfolio.html', '<!DOCTYPE html><html><body><main><section id="portfolio"><div class="project"><h3>Sample Dashboard App</h3><p>Built cleanly.</p><img src="images/hero.png"></div></section></main></body></html>');
        $zip->addFromString('sample-html/blog.html', '<!DOCTYPE html><html><body><main><article><h2>Design Systems 101</h2><p>Clean UI architecture guide.</p><img src="images/hero.png"></article></main></body></html>');
        $zip->addFromString('sample-html/faq.html', '<!DOCTYPE html><html><body><main><details><summary>How fast do you deliver?</summary><p>Weekly sprint milestones.</p></details></main></body></html>');
        $zip->addFromString('sample-html/css/style.css', 'body { font-family: sans-serif; background: url(../images/hero.png); }');
        $zip->addFromString('sample-html/js/main.js', 'console.log("Custom HTML theme ready");');
        $zip->addFromString('sample-html/images/hero.png', 'PNGDATA');
        $zip->addFromString('sample-html/plugins/aos_motion/aos.css', '[data-aos] { transition: opacity 0.4s ease; }');
        $zip->addFromString('sample-html/plugins/aos_motion/aos.js', 'window.AOSMotion = { init: function(){} };');
        $zip->addFromString('sample-html/assets/vendor/swiper_slider/swiper.min.js', 'window.SwiperSlider = {};');

        $zip->close();

        return new UploadedFile($tmpPath, 'sample-html.zip', 'application/zip', null, true);
    }

    private function cleanupThemeArtifacts(string $themeKey): void
    {
        foreach ([
            resource_path("views/frontend/themes/{$themeKey}"),
            resource_path("css/frontend/{$themeKey}"),
            resource_path("js/frontend/{$themeKey}"),
            public_path("themes/{$themeKey}"),
            public_path("images/themes/{$themeKey}"),
            public_path('assets/plugins/aos_motion'),
            public_path('assets/plugins/swiper_slider'),
        ] as $dir) {
            if (File::isDirectory($dir)) {
                File::deleteDirectory($dir);
            }
        }

        foreach ([
            resource_path("css/frontend/{$themeKey}.css"),
            resource_path("js/frontend/{$themeKey}.js"),
            base_path($this->expectedSeederFile),
        ] as $file) {
            if (File::exists($file)) {
                File::delete($file);
            }
        }

        foreach ([storage_path('app/queued_themes'), storage_path('app/tmp_themes')] as $tmpDir) {
            if (File::isDirectory($tmpDir)) {
                foreach (File::files($tmpDir) as $f) {
                    if (str_starts_with($f->getFilename(), 'upload_')) {
                        @unlink($f->getPathname());
                    }
                }
            }
        }
    }
}
