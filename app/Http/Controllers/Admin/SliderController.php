<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\SiteSetting;
use App\Models\Slider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SliderController extends Controller
{
    private const ALLOWED_THEMES = 'all,developer,graphic_designer,uiux_designer,app_developer,app_software_developer,digital_designer_illustrator,laravel_developer';

    /**
     * Display a listing of hero slides grouped by theme.
     */
    public function index(Request $request): View
    {
        $activeTheme = SiteSetting::getActiveTheme();
        $selectedTheme = $request->query('theme', $activeTheme);
        $themes = SiteSetting::getAvailableThemes();

        $sliders = Slider::query()
            ->orderBy('theme')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $this->data['sliders'] = $sliders;
        $this->data['activeTheme'] = $activeTheme;
        $this->data['selectedTheme'] = $selectedTheme;
        $this->data['themes'] = $themes;

        return view('admin.sliders.index', $this->data);
    }

    /**
     * Store a newly created hero slide.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSlide($request);

        if ($request->hasFile('image_file')) {
            $uploadedPath = uploadFile($request->file('image_file'), 'uploads/sliders', 'slider');
            if ($uploadedPath) {
                $validated['image'] = $uploadedPath;
            }
        }

        unset($validated['image_file'], $validated['tags_input']);

        $slider = Slider::create($validated);

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'slider',
            'title' => "Hero Slide Created: {$slider->title_line1}",
            'message' => "Slide '{$slider->title_line1}' was added for theme '{$slider->theme}'.",
            'action_url' => route('admin.sliders.index', ['edit' => $slider->id, 'theme' => $slider->theme]),
            'icon' => 'image',
            'color' => 'indigo',
        ]);

        flash()->success('Hero slide created successfully.');

        return redirect()->route('admin.sliders.index', ['theme' => $slider->theme]);
    }

    /**
     * Update an existing hero slide.
     */
    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $validated = $this->validateSlide($request);

        if ($request->hasFile('image_file')) {
            $uploadedPath = uploadFile($request->file('image_file'), 'uploads/sliders', 'slider');
            if ($uploadedPath) {
                $validated['image'] = $uploadedPath;
            }
        } elseif (! $request->filled('image')) {
            $validated['image'] = $request->boolean('remove_image') ? null : $slider->image;
        }

        unset($validated['image_file'], $validated['tags_input'], $validated['remove_image']);

        $slider->update($validated);

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'slider',
            'title' => "Hero Slide Updated: {$slider->title_line1}",
            'message' => "Slide '{$slider->title_line1}' ({$slider->theme}) was updated.",
            'action_url' => route('admin.sliders.index', ['edit' => $slider->id, 'theme' => $slider->theme]),
            'icon' => 'image',
            'color' => 'indigo',
        ]);

        flash()->success('Hero slide updated successfully.');

        return redirect()->route('admin.sliders.index', ['theme' => $slider->theme]);
    }

    /**
     * Toggle active status of a hero slide.
     */
    public function toggleActive(Slider $slider): JsonResponse|RedirectResponse
    {
        $slider->update(['is_active' => ! $slider->is_active]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $slider->is_active,
            ]);
        }

        flash()->success('Slide visibility updated.');

        return redirect()->route('admin.sliders.index', ['theme' => $slider->theme]);
    }

    /**
     * Delete a hero slide.
     */
    public function destroy(Slider $slider): RedirectResponse
    {
        $title = $slider->title_line1;
        $theme = $slider->theme;
        $slider->delete();

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'slider',
            'title' => "Hero Slide Deleted: {$title}",
            'message' => "Hero slide '{$title}' was removed.",
            'action_url' => route('admin.sliders.index', ['theme' => $theme]),
            'icon' => 'trash',
            'color' => 'rose',
        ]);

        flash()->delete('Hero slide deleted successfully.');

        return redirect()->route('admin.sliders.index', ['theme' => $theme]);
    }

    /**
     * Validate and normalize slide input payload.
     */
    private function validateSlide(Request $request): array
    {
        $validated = $request->validate([
            'theme' => 'required|string|in:' . self::ALLOWED_THEMES,
            'tag' => 'nullable|string|max:255',
            'title_line1' => 'required|string|max:255',
            'title_line2' => 'nullable|string|max:255',
            'title_line3' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_text' => 'nullable|string|max:100',
            'cta_url' => 'nullable|string|max:255',
            'cta2_text' => 'nullable|string|max:100',
            'cta2_url' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:120',
            'tags_input' => 'nullable|string|max:500',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:10240',
            'remove_image' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $rawTags = trim((string) ($validated['tags_input'] ?? ''));
        $validated['tags_json'] = $rawTags !== ''
            ? array_values(array_filter(array_map('trim', explode(',', $rawTags))))
            : [];

        if (! $request->filled('sort_order')) {
            unset($validated['sort_order']);
        }

        return $validated;
    }
}
