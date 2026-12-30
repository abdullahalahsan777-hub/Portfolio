<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\ThemePackageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Default settings redirect to General Settings.
     */
    public function index(): RedirectResponse
    {
        return redirect()->route('admin.settings.general');
    }

    /**
     * 1. General Settings Page
     */
    public function general(): View
    {
        $this->data['settings'] = SiteSetting::all()->pluck('value', 'key')->toArray();

        return view('admin.settings.general', $this->data);
    }

    /**
     * Update General Settings (With all fields from Image)
     */
    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:150',
            'site_title' => 'nullable|string|max:150',
            'site_logo_text' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:250',
            'email' => 'nullable|email|max:120',
            'contact_email' => 'nullable|email|max:120',
            'whatsapp' => 'nullable|string|max:50',
            'phone_one' => 'nullable|string|max:50',
            'phone_two' => 'nullable|string|max:50',
            'contact_phone' => 'nullable|string|max:50',
            'teams' => 'nullable|string|max:100',
            'theme_mode' => 'nullable|string|in:dark,light,system',
            'about_software' => 'nullable|string|max:1000',
        ]);

        // Keep system aliases in sync with new fields
        if (!empty($validated['site_name'])) {
            $validated['site_title'] = $validated['site_name'];
            if (empty($validated['site_logo_text'])) {
                $validated['site_logo_text'] = $validated['site_name'];
            }
        }
        if (!empty($validated['email'])) {
            $validated['contact_email'] = $validated['email'];
        }
        if (!empty($validated['location'])) {
            $validated['contact_location'] = $validated['location'];
        }
        if (!empty($validated['phone_one'])) {
            $validated['contact_phone'] = $validated['phone_one'];
        }

        foreach ($validated as $key => $value) {
            SiteSetting::set($key, $value, 'general');
        }

        if (!empty($validated['theme_mode'])) {
            session(['user_theme_mode' => $validated['theme_mode']]);
        }

        $actor = Auth::user();
        $actorName = $actor ? $actor->name : 'An administrator';
        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'settings',
            'title' => 'General Site Settings Saved',
            'message' => "{$actorName} updated the general site configuration (branding, contact details, and metadata) on " . now()->format('M d, Y \a\t h:i A') . ". Changes are now live across the public website.",
            'action_url' => route('admin.settings.general'),
            'icon' => 'settings',
            'color' => 'indigo',
        ]);

        flash()->success('General settings updated successfully.');

        return redirect()->back();
    }

    /**
     * 2. Theme Settings Page (Separated in its own file)
     */
    public function theme(): View
    {
        $this->data['settings'] = SiteSetting::all()->pluck('value', 'key')->toArray();
        $this->data['customThemes'] = SiteSetting::getCustomThemes();
        $this->data['themeUploadJobs'] = array_values(SiteSetting::getThemeUploadJobs());

        return view('admin.settings.theme', $this->data);
    }

    /**
     * Update Active Theme and Theme Mode
     */
    public function updateTheme(Request $request, ThemePackageService $themeService): RedirectResponse
    {
        $validated = $request->validate([
            'active_theme' => ['required', 'string', SiteSetting::getAllowedThemesRule(false)],
            'theme_mode' => 'nullable|string|in:dark,light,system',
        ]);

        $previousTheme = SiteSetting::getActiveTheme();
        $previousMode = SiteSetting::get('theme_mode', 'system');
        $themeSwitched = $previousTheme !== $validated['active_theme'];

        if (empty($validated['theme_mode']) || ($themeSwitched && $validated['theme_mode'] === $previousMode)) {
            $validated['theme_mode'] = SiteSetting::getThemeDefaultMode($validated['active_theme']);
        }

        SiteSetting::set('active_theme', $validated['active_theme'], 'theme');
        SiteSetting::set('theme_mode', $validated['theme_mode'], 'theme');

        session([
            'user_theme' => $validated['active_theme'],
            'user_theme_mode' => $validated['theme_mode'],
        ]);

        $themeTitle = ucfirst(str_replace('_', ' ', $validated['active_theme']));
        $actorName = Auth::user()?->name ?? 'User';
        $themeService->notifyThemeEvent(
            'theme.activated',
            "Theme Settings Changed: {$themeTitle}",
            "{$actorName} switched the active portfolio theme to '{$themeTitle}' ({$validated['theme_mode']} mode).",
            Auth::id(),
            [
                'action' => 'activate',
                'theme_key' => $validated['active_theme'],
                'theme_title' => $themeTitle,
                'theme_mode' => $validated['theme_mode'],
            ],
            'settings',
            'purple',
            true
        );

        flash()->success('Theme settings updated and applied successfully.');

        return redirect()->back();
    }

    /**
     * Queue an uploaded HTML or Blade theme package (.zip) for background CLI/Queue installation & DB seeding.
     */
    public function uploadTheme(Request $request, ThemePackageService $themeService): JsonResponse|RedirectResponse
    {
        $actor = Auth::user() ?? Auth::guard('admin')->user();
        $actorId = $actor?->id;
        $actorName = $actor?->name ?? 'System';
        $actorRole = $actor instanceof User ? ($actor->isSuperAdmin() ? 'superadmin' : ($actor->role ?? 'user')) : 'user';
        $attemptedTitle = trim((string) ($request->input('theme_title') ?: ($request->input('theme_name') ?: 'Uploaded Theme')));

        try {
            $validated = $request->validate([
                'theme_zip' => 'required|file|mimes:zip|max:51200',
                'theme_title' => 'required_without:theme_name|nullable|string|max:100',
                'theme_name' => 'nullable|string|max:48',
                'accent_color' => ['nullable', 'string', 'regex:/^#?[0-9a-fA-F]{6}$/'],
                'description' => 'nullable|string|max:300',
            ]);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Theme upload validation failed.';
            $themeService->notifyThemeEvent(
                'upload.rejected',
                "Theme Upload Rejected: {$attemptedTitle}",
                "{$actorName} ({$actorRole}) attempted a theme upload rejected at validation: {$firstError}",
                $actorId,
                [
                    'action' => 'upload',
                    'step' => 'rejected',
                    'theme_title' => $attemptedTitle,
                    'errors' => $e->errors(),
                ],
                'warning',
                'amber',
                true
            );

            throw $e;
        }

        try {
            $meta = collect($validated)->except('theme_zip')->all();
            $job = $themeService->dispatchBackgroundUpload($request->file('theme_zip'), $meta, $actorId);
            session()->forget('user_theme');

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Theme '{$job['theme_title']}' queued for background installation & seeding.",
                    'job' => $job,
                ]);
            }

            flash()->info("Theme '{$job['theme_title']}' queued! Background job & CLI worker are extracting pages, generating Seeder, and seeding the database.");
        } catch (\Throwable $e) {
            $themeService->notifyThemeEvent(
                'upload.rejected',
                "Theme Upload Failed to Queue: {$attemptedTitle}",
                "{$actorName} ({$actorRole}) encountered a pre-queue upload error: " . Str::limit($e->getMessage(), 200),
                $actorId,
                [
                    'action' => 'upload',
                    'step' => 'rejected',
                    'theme_title' => $attemptedTitle,
                ],
                'warning',
                'rose',
                true
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            flash()->error($e->getMessage());
        }

        return redirect()->route('admin.settings.theme');
    }

    /**
     * Return JSON status of background theme upload, page analysis, and seeding jobs.
     */
    public function themeJobsStatus(): JsonResponse
    {
        return response()->json([
            'jobs' => array_values(SiteSetting::getThemeUploadJobs()),
        ]);
    }

    /**
     * Export and download any theme (built-in or uploaded) organized cleanly into folders (.zip).
     */
    public function downloadTheme(string $themeKey, ThemePackageService $themeService)
    {
        try {
            $zipPath = $themeService->exportThemeZip($themeKey);
            $themes = SiteSetting::getAvailableThemes();
            $themeTitle = $themes[$themeKey]['name'] ?? Str::headline($themeKey);
            $actorName = Auth::user()?->name ?? 'User';

            $themeService->notifyThemeEvent(
                'theme.downloaded',
                "Theme Package Downloaded: {$themeTitle}",
                "{$actorName} exported and downloaded '{$themeKey}_theme.zip'.",
                Auth::id(),
                [
                    'action' => 'download',
                    'theme_key' => $themeKey,
                    'theme_title' => $themeTitle,
                ],
                'settings',
                'sky',
                true
            );

            return response()->download($zipPath, "{$themeKey}_theme.zip")->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            flash()->error($e->getMessage());

            return redirect()->route('admin.settings.theme');
        }
    }

    /**
     * Queue deletion of an uploaded custom theme via background jobs queue + CLI worker.
     * Built-in default themes cannot be deleted; themes uploaded by Superadmin can only be deleted by Superadmin.
     */
    public function deleteTheme(Request $request, string $themeKey, ThemePackageService $themeService): JsonResponse|RedirectResponse
    {
        if (SiteSetting::isDefaultTheme($themeKey)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Default built-in themes cannot be deleted.',
                ], 422);
            }

            flash()->error('Default built-in themes cannot be deleted.');

            return redirect()->route('admin.settings.theme');
        }

        $customThemes = SiteSetting::getCustomThemes();
        if (! isset($customThemes[$themeKey])) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Uploaded theme '{$themeKey}' does not exist.",
                ], 404);
            }

            flash()->error("Uploaded theme '{$themeKey}' does not exist.");

            return redirect()->route('admin.settings.theme');
        }

        /** @var User|null $currentUser */
        $currentUser = Auth::user() ?? Auth::guard('admin')->user();
        if (! $themeService->canDeleteTheme($themeKey, $currentUser)) {
            $actorName = $currentUser?->name ?? 'Unknown User';
            $actorRole = $currentUser?->role ?? 'user';

            $themeService->notifyThemeEvent(
                'delete.blocked',
                "Blocked Unauthorized Theme Deletion: {$themeKey}",
                "{$actorName} ({$actorRole}) attempted to delete Super Admin-uploaded theme '{$themeKey}' without Super Admin permission.",
                $currentUser?->id,
                [
                    'action' => 'delete',
                    'step' => 'blocked',
                    'theme_key' => $themeKey,
                ],
                'warning',
                'amber',
                true
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden: Only a Super Admin can delete themes uploaded by a Super Admin.',
                ], 403);
            }

            abort(403, 'Only a Super Admin can delete themes uploaded by a Super Admin.');
        }

        try {
            $job = $themeService->dispatchBackgroundDelete($themeKey, $currentUser?->id);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Theme '{$job['theme_title']}' deletion queued for background processing.",
                    'job' => $job,
                ]);
            }

            flash()->info("Theme '{$job['theme_title']}' deletion queued! Background job & CLI worker are removing files, plugins, seeder, and database records.");
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            flash()->error($e->getMessage());
        }

        return redirect()->route('admin.settings.theme');
    }

    /**
     * 3. Image Upload Settings Page (Software Logo, Favicon, Mini Logo, Placeholder)
     */
    public function images(): View
    {
        $this->data['settings'] = SiteSetting::all()->pluck('value', 'key')->toArray();

        return view('admin.settings.images', $this->data);
    }

    /**
     * Process Image Uploads
     */
    public function updateImages(Request $request): RedirectResponse
    {
        $request->validate([
            'software_logo' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'site_favicon' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:2048',
            'mini_logo' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'site_placeholder' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'two_word_logo_image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'logo_word_one' => 'nullable|string|max:50',
            'logo_word_two' => 'nullable|string|max:50',
        ]);

        $uploadPath = public_path('uploads/settings');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $imageFields = [
            'software_logo' => 'logo',
            'site_favicon' => 'favicon',
            'mini_logo' => 'mini',
            'site_placeholder' => 'placeholder',
            'two_word_logo_image' => 'two_word_logo',
        ];

        $uploadedCount = 0;
        $textUpdated = false;

        foreach ($imageFields as $field => $prefix) {
            if ($request->hasFile($field)) {
                $uploadedPath = uploadFile($request->file($field), 'uploads/settings', $prefix);
                if ($uploadedPath) {
                    SiteSetting::set($field, $uploadedPath, 'images');
                    $uploadedCount++;
                }
            }
        }

        // Handle Two-Word Logo Text inputs
        if ($request->has('logo_word_one') || $request->has('logo_word_two')) {
            $wordOne = trim((string) $request->input('logo_word_one', ''));
            $wordTwo = trim((string) $request->input('logo_word_two', ''));

            SiteSetting::set('logo_word_one', $wordOne, 'images');
            SiteSetting::set('logo_word_two', $wordTwo, 'images');

            // Keep site_logo_text synchronized
            $combined = trim("{$wordOne} {$wordTwo}");
            if (!empty($combined)) {
                SiteSetting::set('site_logo_text', $combined, 'general');
            }
            $textUpdated = true;
        }

        if ($uploadedCount === 0 && !$textUpdated) {
            flash()->info('No changes were made. Current image assets preserved.');

            return redirect()->back();
        }

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'settings',
            'title' => 'Brand & Asset Images Updated',
            'message' => $uploadedCount > 0
                ? "{$uploadedCount} brand media asset(s) and logo settings were updated."
                : 'Website two-word logo was updated successfully.',
            'action_url' => route('admin.settings.images'),
            'icon' => 'settings',
            'color' => 'emerald',
        ]);

        flash()->success('Brand logo & image assets updated successfully.');

        return redirect()->back();
    }

    /**
     * Social Media Settings Page.
     */
    public function social(): View
    {
        $this->data['settings'] = SiteSetting::all()->pluck('value', 'key')->toArray();

        return view('admin.settings.social', $this->data);
    }

    /**
     * Update Social Media Links
     */
    public function updateSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'social_facebook' => 'nullable|string|max:255',
            'social_instagram' => 'nullable|string|max:255',
            'social_linkedin' => 'nullable|string|max:255',
            'social_pinterest' => 'nullable|string|max:255',
            'social_tiktok' => 'nullable|string|max:255',
            'social_youtube' => 'nullable|string|max:255',
            'social_github' => 'nullable|string|max:255',
            'social_twitter' => 'nullable|string|max:255',
            'social_dribbble' => 'nullable|string|max:255',
            'social_behance' => 'nullable|string|max:255',
        ]);

        foreach ($validated as $key => $value) {
            SiteSetting::set($key, $value, 'social');
        }

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'settings',
            'title' => 'Social Links Updated',
            'message' => 'Social profiles and external channel links were updated.',
            'action_url' => route('admin.settings.social'),
            'icon' => 'settings',
            'color' => 'amber',
        ]);

        flash()->success('Social media links saved successfully.');

        return redirect()->back();
    }

    /**
     * Legacy / Direct Update Handler for backwards compatibility
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'active_theme' => ['nullable', 'string', SiteSetting::getAllowedThemesRule(false)],
            'theme_mode' => 'nullable|string|in:dark,light,system',
            'site_title' => 'nullable|string|max:150',
            'site_logo_text' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:120',
            'contact_phone' => 'nullable|string|max:50',
            'contact_location' => 'nullable|string|max:200',
        ]);

        foreach ($validated as $key => $value) {
            if ($value !== null) {
                SiteSetting::set($key, $value, 'settings');
            }
        }

        if (!empty($validated['active_theme'])) {
            session(['user_theme' => $validated['active_theme']]);
        }
        if (!empty($validated['theme_mode'])) {
            session(['user_theme_mode' => $validated['theme_mode']]);
        }

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'settings',
            'title' => 'Settings Updated',
            'message' => 'System settings and configurations were updated.',
            'action_url' => route('admin.settings.general'),
            'icon' => 'settings',
            'color' => 'indigo',
        ]);

        flash()->success('Settings updated successfully.');

        return redirect()->back();
    }
}
