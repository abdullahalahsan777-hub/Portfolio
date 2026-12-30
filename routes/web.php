<?php

// All Admins Controllers
use App\Http\Controllers\Admin\AiController as AdminAiController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogController;
use App\Http\Controllers\Admin\ContactMessageController as AdminMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\LogViewerController as AdminLogController;
use App\Http\Controllers\Admin\MaintenanceController as AdminMaintenanceController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PricingPlanController as AdminPricingController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ReorderController as AdminReorderController;
use App\Http\Controllers\Admin\ResumeController as AdminResumeController;
use App\Http\Controllers\Admin\SendEmailController as AdminSendEmailController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VersionController as AdminVersionController;
use App\Http\Controllers\Admin\WebsiteContentController as AdminWebsiteController;

// Auth Controller
use App\Http\Controllers\Auth\AuthController;

// All Frontend Controller
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\PortfolioController;

// All Users Controllers
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// Illuminate Support Facades
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Frontend Routes
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/services', [PortfolioController::class, 'services'])->name('services');
Route::get('/portfolio', [PortfolioController::class, 'portfolio'])->name('portfolio');
Route::get('/gallery', [PortfolioController::class, 'gallery'])->name('gallery');
Route::get('/blog', [PortfolioController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PortfolioController::class, 'blogDetail'])->name('blog.detail');
Route::get('/faq', [PortfolioController::class, 'faq'])->name('faq');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [PortfolioController::class, 'privacyPolicy'])->name('privacy');
Route::get('/terms-and-conditions', [PortfolioController::class, 'terms'])->name('terms');
Route::get('/cookies', [PortfolioController::class, 'cookies'])->name('cookies');
Route::get('/careers', [PortfolioController::class, 'careers'])->name('careers');
Route::get('/page/{slug}', [PortfolioController::class, 'themePage'])->where('slug', '[a-z0-9_-]+')->name('theme.page');
Route::post('/contact', [PortfolioController::class, 'submitContact'])->name('contact.submit')->middleware('throttle:15,1');
Route::get('/download-cv', [PortfolioController::class, 'downloadCv'])->name('cv.download');

// Newsletter Subscription Routes
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe')->middleware('throttle:15,1');
Route::get('/newsletter/count', [NewsletterController::class, 'count'])->name('newsletter.count');

// Browser Error Reporting Endpoint (Client Runtime Logging)
Route::post('/log/browser-error', [AdminLogController::class, 'recordBrowserError'])->name('log.browser.error')->middleware('throttle:30,1');

// Legacy Route Aliases
Route::get('/projects', [PortfolioController::class, 'portfolio'])->name('project');
Route::get('/service', [PortfolioController::class, 'services'])->name('service');
Route::get('/resume', [PortfolioController::class, 'index'])->name('resume');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');

    // Password Reset Routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update')->middleware('throttle:5,1');

    // Social Authentication (Google, Facebook & GitHub)
    Route::get('/auth/{provider}', [AuthController::class, 'redirectToProvider'])->name('auth.social');
    Route::get('/auth/{provider}/callback', [AuthController::class, 'handleProviderCallback'])->name('auth.social.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Frontend User Dashboard
Route::middleware(['auth'])->prefix('dashboard')->name('user.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');
    Route::post('/profile', [UserDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/password', [UserDashboardController::class, 'updatePassword'])->name('password.update');
});

// Studio & Management Panel Routes (Accessible to all authenticated users, with system/user modules restricted to admin)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Website Group (Editable Elements)
    Route::prefix('website')->name('website.')->group(function () {
        Route::get('/content', [AdminWebsiteController::class, 'index'])->name('content');
        Route::post('/content', [AdminWebsiteController::class, 'update'])->name('content.update');
    });

    // Page Elements (Home, About, Contact, Service, Project, Resume, Blog, FAQ)
    Route::prefix('pages')->name('pages.')->group(function () {
        Route::get('/', [AdminWebsiteController::class, 'home'])->name('index');
        Route::get('/home', [AdminWebsiteController::class, 'home'])->name('home');
        Route::get('/about', [AdminWebsiteController::class, 'about'])->name('about');
        Route::get('/contact', [AdminWebsiteController::class, 'contact'])->name('contact');
        Route::get('/service', [AdminWebsiteController::class, 'service'])->name('service');
        Route::get('/project', [AdminWebsiteController::class, 'project'])->name('project');
        Route::get('/portfolio', [AdminWebsiteController::class, 'project'])->name('portfolio');
        Route::get('/resume', [AdminWebsiteController::class, 'resume'])->name('resume');
        Route::get('/blog', [AdminWebsiteController::class, 'blog'])->name('blog');
        Route::get('/faq', [AdminWebsiteController::class, 'faq'])->name('faq');
        Route::post('/update', [AdminWebsiteController::class, 'update'])->name('update');
    });

    // Content Resource Managers (Under Website Group in navigation)
    Route::post('/sliders/{slider}/toggle-active', [AdminSliderController::class, 'toggleActive'])->name('sliders.toggleActive');
    Route::resource('sliders', AdminSliderController::class)->except(['create', 'edit', 'show']);
    Route::resource('services', AdminServiceController::class)->except(['create', 'edit', 'show']);
    Route::resource('projects', AdminProjectController::class);
    Route::post('/galleries/{gallery}/toggle-active', [AdminGalleryController::class, 'toggleActive'])->name('galleries.toggleActive');
    Route::post('/galleries/{gallery}/toggle-featured', [AdminGalleryController::class, 'toggleFeatured'])->name('galleries.toggleFeatured');
    Route::resource('galleries', AdminGalleryController::class)->except(['create', 'edit', 'show']);
    Route::resource('skills', AdminSkillController::class)->except(['create', 'edit', 'show']);
    Route::post('/resume/upload-pdf', [AdminResumeController::class, 'uploadPdf'])->name('resume.uploadPdf');
    Route::delete('/resume/delete-pdf', [AdminResumeController::class, 'deletePdf'])->name('resume.deletePdf');
    Route::resource('resume', AdminResumeController::class)->except(['create', 'edit', 'show']);
    Route::resource('blog', AdminBlogController::class);
    Route::resource('faqs', AdminFaqController::class)->except(['create', 'edit', 'show']);
    Route::resource('pricing', AdminPricingController::class);
    Route::resource('testimonials', AdminTestimonialController::class);
    Route::post('/reorder', [AdminReorderController::class, 'reorder'])->name('reorder');

    // Inquiries / Messages Module
    Route::prefix('messages')->name('messages.')->group(function() {
        Route::get('/', [AdminMessageController::class, 'index'])->name('index');
        Route::post('/batch', [AdminMessageController::class, 'batchAction'])->name('batch');
        Route::post('/upload-attachment', [AdminMessageController::class, 'uploadAttachment'])->name('uploadAttachment');
        Route::post('/delete-attachment', [AdminMessageController::class, 'deleteAttachment'])->name('deleteAttachment');
        Route::post('/autosave-draft', [AdminMessageController::class, 'autosaveDraft'])->name('autosaveDraft');
        Route::post('/send-compose', [AdminMessageController::class, 'sendCompose'])->name('sendCompose');
        Route::post('/empty-trash', [AdminMessageController::class, 'emptyTrash'])->name('emptyTrash');
        Route::post('/{id}/restore', [AdminMessageController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force-delete', [AdminMessageController::class, 'forceDelete'])->name('forceDelete');
        Route::get('/{message}', [AdminMessageController::class, 'show'])->name('show');
        Route::post('/{message}/toggle-read', [AdminMessageController::class, 'toggleRead'])->name('toggleRead');
        Route::post('/{message}/toggle-important', [AdminMessageController::class, 'toggleImportant'])->name('toggleImportant');
        Route::post('/{message}/reply', [AdminMessageController::class, 'reply'])->name('reply');
        Route::get('/{message}/preview-reply', [AdminMessageController::class, 'previewReply'])->name('previewReply');
        Route::delete('/{message}', [AdminMessageController::class, 'destroy'])->name('destroy');
    });

    // Newsletter Subscribers Module
    Route::prefix('subscribers')->name('subscribers.')->group(function () {
        Route::get('/', [AdminSubscriberController::class, 'index'])->name('index');
        Route::post('/bulk', [AdminSubscriberController::class, 'bulk'])->name('bulk');
        Route::delete('/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('destroy');
    });

    // Notifications Module (System Group)
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [AdminNotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [AdminNotificationController::class, 'unreadCount'])->name('unreadCount');
        Route::post('/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('markAllRead');
        Route::post('/clear-read', [AdminNotificationController::class, 'clearRead'])->name('clearRead');
        Route::post('/bulk', [AdminNotificationController::class, 'bulkAction'])->name('bulk');
        Route::get('/{notification}', [AdminNotificationController::class, 'show'])->name('show');
        Route::post('/{notification}/toggle-read', [AdminNotificationController::class, 'toggleRead'])->name('toggleRead');
        Route::delete('/{notification}', [AdminNotificationController::class, 'destroy'])->name('destroy');
    });

    // Settings Routes
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [AdminSettingController::class, 'index'])->name('index');

        // General Settings
        Route::get('/general', [AdminSettingController::class, 'general'])->name('general');
        Route::post('/general', [AdminSettingController::class, 'updateGeneral'])->name('general.update');

        // Theme Settings
        Route::get('/theme', [AdminSettingController::class, 'theme'])->name('theme');
        Route::post('/theme', [AdminSettingController::class, 'updateTheme'])->name('theme.update');
        Route::post('/theme/upload', [AdminSettingController::class, 'uploadTheme'])->name('theme.upload');
        Route::get('/theme/jobs-status', [AdminSettingController::class, 'themeJobsStatus'])->name('theme.jobsStatus');
        Route::get('/theme/{themeKey}/download', [AdminSettingController::class, 'downloadTheme'])->where('themeKey', '[a-z0-9_]+')->name('theme.download');
        Route::delete('/theme/{themeKey}', [AdminSettingController::class, 'deleteTheme'])->where('themeKey', '[a-z0-9_]+')->name('theme.delete');

        // Image Upload
        Route::get('/images', [AdminSettingController::class, 'images'])->name('images');
        Route::post('/images', [AdminSettingController::class, 'updateImages'])->name('images.update');

        // Social Media
        Route::get('/social', [AdminSettingController::class, 'social'])->name('social');
        Route::post('/social', [AdminSettingController::class, 'updateSocial'])->name('social.update');

        // Backward compatibility
        Route::post('/', [AdminSettingController::class, 'update'])->name('update');
    });

    // Admin Profile & Account Settings
    Route::get('/profile', [AdminUserController::class, 'profile'])->name('profile');
    Route::get('/account', [AdminUserController::class, 'account'])->name('account');
    Route::post('/account/profile', [AdminUserController::class, 'updateAccountProfile'])->name('account.profile');
    Route::post('/account/password', [AdminUserController::class, 'updateAccountPassword'])->name('account.password');
    Route::post('/account/resume-pdf', [AdminResumeController::class, 'uploadPdf'])->name('account.uploadPdf');
    Route::delete('/account/resume-pdf', [AdminResumeController::class, 'deletePdf'])->name('account.deletePdf');

    // ONLY ADMIN CAN ACCESS: System Maintenance & User Management
    Route::middleware(['admin'])->group(function () {

        // Help Center (GitHub Updates, Cache & Queue Controls)
        Route::get('/help-center', [AdminMaintenanceController::class, 'helpCenter'])->name('help-center.index');

        // Maintenance & System Management Module
        Route::prefix('maintenance')->name('maintenance.')->group(function() {
            Route::get('/', [AdminMaintenanceController::class, 'index'])->name('index');
            Route::post('/cache', [AdminMaintenanceController::class, 'clearCache'])->name('clearCache');
            Route::post('/toggle', [AdminMaintenanceController::class, 'toggleMaintenance'])->name('toggle');
            Route::get('/preview-email', [AdminMaintenanceController::class, 'previewEmail'])->name('previewEmail');
            Route::post('/send-test-email', [AdminMaintenanceController::class, 'sendTestEmail'])->name('sendTestEmail');
            Route::post('/upgrade-status', [AdminMaintenanceController::class, 'upgradeStatus'])->name('upgradeStatus');
            Route::post('/queue/work', [AdminMaintenanceController::class, 'runQueueWorker'])->name('queueWork');
            Route::post('/queue/retry', [AdminMaintenanceController::class, 'retryFailedJobs'])->name('queueRetry');
            Route::post('/queue/flush', [AdminMaintenanceController::class, 'flushFailedJobs'])->name('queueFlush');
            Route::post('/queue/clear', [AdminMaintenanceController::class, 'clearQueue'])->name('queueClear');
        });

        // User Management Module (Admin & Superadmin Only)
        Route::prefix('users')->name('users.')->group(function() {
            Route::get('/', [AdminUserController::class, 'index'])->name('index');
            Route::post('/', [AdminUserController::class, 'store'])->name('store');
            Route::get('/{user}', [AdminUserController::class, 'show'])->name('show');
            Route::put('/{user}', [AdminUserController::class, 'update'])->name('update');
            Route::post('/{user}/role', [AdminUserController::class, 'toggleRole'])->name('toggleRole');
            Route::post('/{user}/set-password', [AdminUserController::class, 'setUserPassword'])->name('setPassword');
            Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy');
        });

        // Send Email Module (Admin & Superadmin Only)
        Route::prefix('send-email')->name('send-email.')->group(function() {
            Route::get('/', [AdminSendEmailController::class, 'index'])->name('index');
            Route::get('/create', [AdminSendEmailController::class, 'create'])->name('create');
            Route::get('/recipients', [AdminSendEmailController::class, 'recipients'])->name('recipients');
            Route::post('/send', [AdminSendEmailController::class, 'send'])->name('send');
            Route::post('/resend-all', [AdminSendEmailController::class, 'resendAll'])->name('resendAll');
            Route::post('/process-queue', [AdminSendEmailController::class, 'processQueue'])->name('processQueue');
            Route::get('/{emailDispatch}', [AdminSendEmailController::class, 'show'])->name('show');
            Route::get('/{emailDispatch}/render', [AdminSendEmailController::class, 'render'])->name('render');
            Route::post('/{emailDispatch}/resend', [AdminSendEmailController::class, 'resend'])->name('resend');
            Route::delete('/{emailDispatch}', [AdminSendEmailController::class, 'destroy'])->name('destroy');
        });

        // Unified Error & System Logs Module (Only Admin Can Access)
        Route::get('/logs', [AdminLogController::class, 'index'])->name('logs.index');
        Route::delete('/logs/clear', [AdminLogController::class, 'clear'])->name('logs.clear');
        Route::get('/logs/download', [AdminLogController::class, 'download'])->name('logs.download');
        Route::post('/logs/test-error', [AdminLogController::class, 'testError'])->name('logs.testError');

        // Software Version Control & Releases Center
        Route::get('/versions', [AdminVersionController::class, 'index'])->name('versions.index');
        Route::get('/versions/{version}/download', [AdminVersionController::class, 'download'])->name('versions.download');
        Route::get('/versions/{version}/readme', [AdminVersionController::class, 'readme'])->name('versions.readme');

        // Automated GitHub System Update & Sync
        Route::match(['get', 'post'], '/system-update/check', [AdminVersionController::class, 'checkUpdate'])->name('systemUpdate.check');
        Route::post('/system-update/apply', [AdminVersionController::class, 'applyUpdate'])->name('systemUpdate.apply');

        // AI Agents & Skills Intelligence Center (SUPERADMIN ONLY)
        Route::middleware(['superadmin'])->group(function () {
            Route::get('/ai/agent', [AdminAiController::class, 'index'])->name('ai.agent');
            Route::match(['get', 'post'], '/ai/agent/preview', [AdminAiController::class, 'preview'])->name('ai.agent.preview');
        });
    });
});

// Redirect legacy admin log interface routes to unified error logs interface
Route::middleware(['auth:admin', 'superadmin'])->group(function () {
    Route::get('/_boost/error-logs', fn () => redirect()->route('admin.logs.index'));
    Route::get('/_boost/error-logs/interface', fn () => redirect()->route('admin.logs.index'))->name('error.logs.interface');
    Route::get('/_boost/browser-logs', fn () => redirect()->route('admin.logs.index', ['source' => 'browser']));
    Route::get('/_boost/browser-logs/interface', fn () => redirect()->route('admin.logs.index', ['source' => 'browser']))->name('browser.logs.interface');
    Route::get('/_boost/laravel-logs', fn () => redirect()->route('admin.logs.index', ['source' => 'laravel']));
    Route::get('/_boost/laravel-logs/interface', fn () => redirect()->route('admin.logs.index', ['source' => 'laravel']))->name('laravel.logs.interface');
});

// Error Pages Showcase & Preview Routes
Route::prefix('errors')->group(function () {
    Route::get('/', function () {
        $errors = [
            '4xx' => [
                '400' => ['title' => 'Bad Request', 'desc' => 'The server cannot process the request due to malformed syntax.', 'color' => '#f59e0b'],
                '401' => ['title' => 'Unauthorized', 'desc' => 'The request requires user authentication credentials that are missing or invalid.', 'color' => '#6366f1'],
                '403' => ['title' => 'Forbidden', 'desc' => 'The server refuses to give the content because the user lacks permission.', 'color' => '#f43f5e'],
                '404' => ['title' => 'Not Found', 'desc' => 'The server cannot find the requested page or URL.', 'color' => '#0090e7'],
                '405' => ['title' => 'Method Not Allowed', 'desc' => 'The HTTP method used (such as GET or POST) is not supported for that resource.', 'color' => '#a855f7'],
                '408' => ['title' => 'Request Timeout', 'desc' => "The server timed out waiting for the browser's request.", 'color' => '#f97316'],
                '410' => ['title' => 'Gone', 'desc' => 'The requested page has been permanently deleted and will not return.', 'color' => '#94a3b8'],
                '429' => ['title' => 'Too Many Requests', 'desc' => 'The user has sent too many requests in a given amount of time (rate-limited).', 'color' => '#eab308'],
            ],
            '5xx' => [
                '500' => ['title' => 'Internal Server Error', 'desc' => 'A generic catch-all error for an unexpected problem on the server.', 'color' => '#ef4444'],
                '502' => ['title' => 'Bad Gateway', 'desc' => 'An upstream or proxy server received an invalid response from another server.', 'color' => '#fb923c'],
                '503' => ['title' => 'Service Unavailable', 'desc' => 'The server is temporarily overloaded or down for maintenance.', 'color' => '#f59e0b'],
                '504' => ['title' => 'Gateway Timeout', 'desc' => 'The server took too long to get a response from an upstream server or database.', 'color' => '#e11d48'],
            ],
        ];
        return view('errors.index', compact('errors'));
    })->name('errors.index');

    Route::get('/{code}', function ($code) {
        $allowed = ['400', '401', '403', '404', '405', '408', '410', '429', '500', '502', '503', '504'];
        if (in_array((string) $code, $allowed, true)) {
            return response()->view("errors.{$code}", [], (int) $code);
        }
        abort(404);
    })->name('errors.show');
});
