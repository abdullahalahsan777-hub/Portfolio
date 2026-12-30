<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioController extends Controller
{
    /**
     * Get the currently active theme from query, session, or database.
     */
    private function getActiveTheme(): string
    {
        $allowedThemes = SiteSetting::getAllowedThemeKeys(false);
        $requestedTheme = request()->query('theme', session('user_theme'));
        if ($requestedTheme && in_array($requestedTheme, $allowedThemes, true)) {
            return $requestedTheme;
        }

        $activeTheme = SiteSetting::get('active_theme', 'developer');
        return in_array($activeTheme, $allowedThemes, true) ? $activeTheme : 'developer';
    }

    /**
     * Get the active theme mode: dark, light, or system.
     */
    private function getThemeMode(): string
    {
        if (request()->has('mode') && in_array(request()->query('mode'), ['dark', 'light', 'system'], true)) {
            return request()->query('mode');
        }

        $themeMode = session('user_theme_mode', SiteSetting::get('theme_mode', 'system'));
        return in_array($themeMode, ['dark', 'light', 'system'], true) ? $themeMode : 'system';
    }

    /**
     * Get global settings key-value array merged with theme content defaults and database values.
     */
    private function getSettings(?string $theme = null, ?string $page = null): array
    {
        $theme = $theme ?: $this->getActiveTheme();
        $allSettings = SiteSetting::all()->pluck('value', 'key')->toArray();
        $themeContents = ThemeContent::forTheme($theme, $page);

        // Merge site settings with theme_contents, with theme_contents taking priority
        $merged = array_merge($allSettings, $themeContents);

        // Normalize bidirectional aliases between site_settings and theme_contents (page options)
        $aliasGroups = [
            ['contact_email', 'footer_email', 'email'],
            ['contact_phone', 'footer_phone', 'phone_one'],
            ['contact_location', 'footer_address', 'location', 'contact_address'],
            ['site_logo_text', 'site_name'],
            ['footer_logo_text', 'site_logo_text', 'site_name'],
            ['footer_about_text', 'footer_bio', 'about_software'],
            ['copyright_text', 'site_copyright'],
            ['testimonials_title', 'testimonials_heading'],
            ['testimonials_subtitle', 'testimonials_description'],
            ['blog_title', 'blog_heading'],
            ['blog_subtitle', 'blog_description'],
        ];

        foreach ($aliasGroups as $group) {
            $resolved = null;
            foreach ($group as $key) {
                if (isset($merged[$key]) && trim((string) $merged[$key]) !== '') {
                    $resolved = $merged[$key];
                    break;
                }
            }
            if ($resolved !== null) {
                foreach ($group as $key) {
                    if (! isset($merged[$key]) || trim((string) $merged[$key]) === '') {
                        $merged[$key] = $resolved;
                    }
                }
            }
        }

        return $merged;
    }

    /**
     * Common blog articles retrieved dynamically from database.
     */
    private function getBlogPosts(?string $theme = null)
    {
        $theme = $theme ?: $this->getActiveTheme();
        $posts = BlogPost::where('is_published', true)->where('theme', $theme)->orderBy('sort_order')->orderBy('id')->get();

        if ($posts->isEmpty()) {
            $posts = BlogPost::where('is_published', true)->whereIn('theme', ['all', $theme])->orderBy('sort_order')->orderBy('id')->get();
        }

        if ($posts->isEmpty()) {
            $posts = BlogPost::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get();
        }

        return $posts;
    }

    /**
     * Common FAQs list retrieved dynamically from database.
     */
    private function getFaqs(?string $theme = null)
    {
        $theme = $theme ?: $this->getActiveTheme();
        $faqs = Faq::where('is_published', true)->where('theme', $theme)->orderBy('sort_order')->orderBy('id')->get();

        if ($faqs->isEmpty()) {
            $faqs = Faq::where('is_published', true)->whereIn('theme', ['all', $theme])->orderBy('sort_order')->orderBy('id')->get();
        }

        if ($faqs->isEmpty()) {
            $faqs = Faq::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get();
        }

        return $faqs;
    }

    /**
     * Show the main portfolio home page.
     */
    public function index(Request $request): View
    {
        $activeTheme = $this->getActiveTheme();
        $settings = $this->getSettings();

        $services = Service::where('theme', $activeTheme)->orderBy('sort_order')->orderBy('id')->get();
        if ($services->count() < 4) {
            $services = Service::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        }
        if ($services->count() < 4) {
            $services = Service::orderBy('sort_order')->orderBy('id')->take(6)->get();
        }

        $projects = Project::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        if ($projects->count() < 4) {
            $projects = Project::orderBy('sort_order')->orderBy('id')->take(4)->get();
        }

        $skills = Skill::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        if ($activeTheme === 'uiux_designer') {
            if ($skills->count() < 9) {
                $skills = Skill::orderBy('sort_order')->orderBy('id')->take(9)->get();
            } else {
                $skills = $skills->take(9);
            }
        } elseif ($activeTheme === 'graphic_designer') {
            if ($skills->count() < 12) {
                $skills = Skill::orderBy('sort_order')->orderBy('id')->take(12)->get();
            } else {
                $skills = $skills->take(12);
            }
        } elseif ($skills->count() < 6) {
            $skills = Skill::orderBy('sort_order')->orderBy('id')->take(12)->get();
        }

        $pricingPlans = PricingPlan::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $testimonials = Testimonial::where('theme', $activeTheme)->orderBy('sort_order')->orderBy('id')->get();
        if ($testimonials->isEmpty()) {
            $testimonials = Testimonial::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        }

        $resumeEducation = ResumeItem::where('type', 'education')->whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        if ($resumeEducation->isEmpty()) {
            $resumeEducation = ResumeItem::where('type', 'education')->orderBy('sort_order')->orderBy('id')->get();
        }

        $resumeExperience = ResumeItem::where('type', 'experience')->whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        if ($resumeExperience->isEmpty()) {
            $resumeExperience = ResumeItem::where('type', 'experience')->orderBy('sort_order')->orderBy('id')->get();
        }

        $blogPosts = $this->getBlogPosts();
        $faqs = $this->getFaqs();

        $recentGalleries = Gallery::active()->forTheme($activeTheme)->where('is_featured', true)->orderBy('sort_order')->orderByDesc('id')->take(8)->get();

        if ($recentGalleries->count() < 4) {
            $recentGalleries = Gallery::active()->forTheme($activeTheme)->orderBy('sort_order')->orderByDesc('id')->take(8)->get();
        }

        if ($recentGalleries->count() < 4) {
            $recentGalleries = Gallery::active()->orderBy('sort_order')->orderByDesc('id')->take(8)->get();
        }

        // Only keep items that have a valid, accessible image
        $recentGalleries = $recentGalleries->filter(fn ($item) => $item->hasValidImage())->values();

        $heroSlides = Slider::active()->where('theme', $activeTheme)->orderBy('sort_order')->orderBy('id')->get();
        if ($heroSlides->isEmpty()) {
            $heroSlides = Slider::active()->forTheme($activeTheme)->orderBy('sort_order')->orderBy('id')->get();
        }
        if ($heroSlides->isEmpty()) {
            $heroSlides = collect([
                new Slider([
                    'theme' => $activeTheme,
                    'tag' => $settings['hero_tag'] ?? 'CREATIVE PORTFOLIO',
                    'title_line1' => $settings['hero_title_line1'] ?? ($settings['hero_title'] ?? 'Crafting'),
                    'title_line2' => $settings['hero_title_line2'] ?? ($settings['hero_subtitle'] ?? 'Digital Experiences'),
                    'title_line3' => $settings['hero_title_line3'] ?? null,
                    'subtitle' => $settings['hero_badge'] ?? null,
                    'description' => $settings['hero_description'] ?? '',
                    'cta_text' => $settings['hero_cta_text'] ?? 'Hire Me',
                    'cta_url' => $settings['hero_cta_url'] ?? '#contact',
                    'cta2_text' => $settings['hero_cta2_text'] ?? 'View Projects',
                    'cta2_url' => $settings['hero_cta2_url'] ?? '#portfolio',
                    'badge_text' => $settings['hero_exp_badge'] ?? null,
                    'image' => $settings['hero_image'] ?? null,
                ]),
            ]);
        }

        $viewName = "frontend.themes.{$activeTheme}.index";
        if (! view()->exists($viewName)) {
            $viewName = 'frontend.themes.graphic_designer.index';
        }

        $themeMode = $this->getThemeMode();

        $themeContents = ThemeContent::forTheme($activeTheme, 'home');

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $settings;
        $this->data['themeContent'] = $themeContents;
        $this->data['contents'] = $themeContents;
        $this->data['services'] = $services;
        $this->data['projects'] = $projects;
        $this->data['skills'] = $skills;
        $this->data['pricingPlans'] = $pricingPlans;
        $this->data['testimonials'] = $testimonials;
        $this->data['resumeEducation'] = $resumeEducation;
        $this->data['resumeExperience'] = $resumeExperience;
        $this->data['blogPosts'] = $blogPosts;
        $this->data['faqs'] = $faqs;
        $this->data['recentGalleries'] = $recentGalleries;
        $this->data['galleries'] = $recentGalleries;
        $this->data['heroSlides'] = $heroSlides;

        return view($viewName, $this->data);
    }

    /**
     * Dedicated About Page.
     */
    public function about(): View
    {
        $activeTheme = $this->getActiveTheme();
        $settings = $this->getSettings(null, 'about');
        $skills = Skill::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        if ($activeTheme === 'graphic_designer') {
            if ($skills->count() < 12) {
                $skills = Skill::orderBy('sort_order')->orderBy('id')->take(12)->get();
            } else {
                $skills = $skills->take(12);
            }
        } elseif ($skills->count() < 4) {
            $skills = Skill::orderBy('sort_order')->orderBy('id')->take(12)->get();
        }

        $resumeExperience = ResumeItem::where('type', 'experience')->whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        if ($resumeExperience->isEmpty()) {
            $resumeExperience = ResumeItem::where('type', 'experience')->orderBy('sort_order')->orderBy('id')->get();
        }

        $resumeEducation = ResumeItem::where('type', 'education')->whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        if ($resumeEducation->isEmpty()) {
            $resumeEducation = ResumeItem::where('type', 'education')->orderBy('sort_order')->orderBy('id')->get();
        }

        $services = Service::where('theme', $activeTheme)->orderBy('sort_order')->orderBy('id')->get();
        if ($services->isEmpty()) {
            $services = Service::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        }
        if ($services->isEmpty()) {
            $services = Service::orderBy('sort_order')->orderBy('id')->take(6)->get();
        }

        $themeMode = $this->getThemeMode();

        $viewName = "frontend.themes.{$activeTheme}.pages.about";
        if (! view()->exists($viewName)) {
            $viewName = 'frontend.themes.graphic_designer.pages.about';
        }

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $settings;
        $this->data['skills'] = $skills;
        $this->data['services'] = $services;
        $this->data['resumeExperience'] = $resumeExperience;
        $this->data['resumeEducation'] = $resumeEducation;

        return view($viewName, $this->data);
    }

    /**
     * Dedicated Portfolio / Works Page.
     */
    public function portfolio(): View
    {
        $activeTheme = $this->getActiveTheme();
        $themeMode = $this->getThemeMode();
        $settings = $this->getSettings(null, 'project');
        $projects = Project::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        if ($projects->count() < 4) {
            $projects = Project::orderBy('sort_order')->orderBy('id')->get();
        }

        $viewName = "frontend.themes.{$activeTheme}.pages.portfolio";
        if (! view()->exists($viewName)) {
            $viewName = 'frontend.themes.graphic_designer.pages.portfolio';
        }

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $settings;
        $this->data['projects'] = $projects;

        return view($viewName, $this->data);
    }

    /**
     * Dedicated Gallery Showcase Page.
     */
    public function gallery(Request $request): View
    {
        $activeTheme = $this->getActiveTheme();
        $themeMode = $this->getThemeMode();
        $settings = $this->getSettings(null, 'gallery');

        $selectedCategory = $request->query('category', 'all');

        $query = Gallery::active()->forTheme($activeTheme)->orderBy('sort_order')->orderByDesc('id');

        $galleries = $query->get();

        if ($galleries->isEmpty()) {
            $galleries = Gallery::active()->orderBy('sort_order')->orderByDesc('id')->get();
        }

        // Only keep items that have a valid, accessible image
        $galleries = $galleries->filter(fn ($item) => $item->hasValidImage())->values();

        $categories = $galleries->pluck('category')->map(fn ($c) => trim($c))->filter()->unique()->values();

        $viewName = "frontend.themes.{$activeTheme}.pages.gallery";
        if (! view()->exists($viewName)) {
            $viewName = 'frontend.themes.laravel_developer.pages.gallery';
        }

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $settings;
        $this->data['galleries'] = $galleries;
        $this->data['categories'] = $categories;
        $this->data['selectedCategory'] = $selectedCategory;

        return view($viewName, $this->data);
    }

    /**
     * Dedicated Blog Listing Page.
     */
    public function blog(): View
    {
        $activeTheme = $this->getActiveTheme();
        $themeMode = $this->getThemeMode();
        $settings = $this->getSettings(null, 'blog');
        $blogPosts = $this->getBlogPosts();

        $viewName = "frontend.themes.{$activeTheme}.pages.blog";
        if (! view()->exists($viewName)) {
            $viewName = 'frontend.themes.graphic_designer.pages.blog';
        }

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $settings;
        $this->data['blogPosts'] = $blogPosts;

        return view($viewName, $this->data);
    }

    /**
     * Dedicated Single Blog Detail Page.
     */
    public function blogDetail(string $slug): View
    {
        $activeTheme = $this->getActiveTheme();
        $themeMode = $this->getThemeMode();
        $settings = $this->getSettings(null, 'blog');
        $allPosts = $this->getBlogPosts();

        $post = BlogPost::where('slug', $slug)->first();
        if (!$post) {
            $post = $allPosts->first();
        }

        if (!$post) {
            abort(404, 'Blog article not found.');
        }

        // Determine true Previous and Next posts reliably based on sequential index in $allPosts
        $currentIndex = $allPosts->search(fn ($p) => ($p->id ?? null) === $post->id);
        $prevPost = null;
        $nextPost = null;

        if ($currentIndex !== false && $allPosts->count() > 1) {
            $prevIndex = $currentIndex > 0 ? $currentIndex - 1 : $allPosts->count() - 1;
            $nextIndex = $currentIndex < ($allPosts->count() - 1) ? $currentIndex + 1 : 0;

            $prevPost = $allPosts->get($prevIndex);
            $nextPost = $allPosts->get($nextIndex);
        }

        $relatedList = collect();
        if ($prevPost) {
            $relatedList->push($prevPost);
        }
        if ($nextPost && ($nextPost->slug ?? '') !== ($prevPost->slug ?? '')) {
            $relatedList->push($nextPost);
        }

        // Fallback fill to guarantee 2 cards when at boundaries or low count
        if ($relatedList->count() < 2) {
            $remaining = $allPosts->filter(function ($p) use ($post, $relatedList) {
                $pSlug = $p['slug'] ?? $p->slug;
                $currentSlug = $post['slug'] ?? $post->slug;
                $alreadyIncluded = $relatedList->contains(fn ($item) => ($item['slug'] ?? $item->slug) === $pSlug);

                return $pSlug !== $currentSlug && ! $alreadyIncluded;
            })->take(2 - $relatedList->count());

            $relatedList = $relatedList->concat($remaining);
        }

        $relatedPosts = $relatedList->values();

        $viewName = "frontend.themes.{$activeTheme}.pages.blog-detail";
        if (! view()->exists($viewName)) {
            $viewName = 'frontend.themes.graphic_designer.pages.blog-detail';
        }

        $this->data['activeTheme']   = $activeTheme;
        $this->data['themeMode']     = $themeMode;
        $this->data['settings']      = $settings;
        $this->data['post']          = $post;
        $this->data['relatedPosts']  = $relatedPosts;
        $this->data['prevPost']      = $prevPost;
        $this->data['nextPost']      = $nextPost;

        return view($viewName, $this->data);
    }

    /**
     * Dedicated FAQ Page.
     */
    public function faq(): View
    {
        $activeTheme = $this->getActiveTheme();
        $themeMode = $this->getThemeMode();
        $settings = $this->getSettings(null, 'faq');
        $faqs = $this->getFaqs();

        $viewName = "frontend.themes.{$activeTheme}.pages.faq";
        if (! view()->exists($viewName)) {
            $viewName = 'frontend.themes.graphic_designer.pages.faq';
        }

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $settings;
        $this->data['faqs'] = $faqs;

        return view($viewName, $this->data);
    }

    /**
     * Dedicated Contact Page.
     */
    public function contact(): View
    {
        $activeTheme = $this->getActiveTheme();
        $themeMode = $this->getThemeMode();
        $settings = $this->getSettings(null, 'contact');

        $viewName = "frontend.themes.{$activeTheme}.pages.contact";
        if (! view()->exists($viewName)) {
            $viewName = 'frontend.themes.graphic_designer.pages.contact';
        }

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $settings;

        return view($viewName, $this->data);
    }

    /**
     * Render any extra theme-specific page uploaded in pages/{slug}.blade.php.
     */
    /**
     * Render the Services page for the active theme.
     */
    public function services(): View
    {
        return $this->renderDynamicPage(['services', 'service'], 'Services', 'Explore professional solutions, development, and consulting services.');
    }

    /**
     * Render the Privacy Policy page for the active theme.
     */
    public function privacyPolicy(): View
    {
        return $this->renderDynamicPage(['privacy-policy', 'privacy'], 'Privacy Policy', 'How we collect, protect, and respect your personal information.');
    }

    /**
     * Render the Terms & Conditions page for the active theme.
     */
    public function terms(): View
    {
        return $this->renderDynamicPage(['terms-and-conditions', 'terms-condition', 'terms'], 'Terms & Conditions', 'Guidelines and service terms governing use of this website.');
    }

    /**
     * Render the Cookies Policy page for the active theme.
     */
    public function cookies(): View
    {
        return $this->renderDynamicPage(['cookies', 'cookie-policy'], 'Cookie Policy', 'How cookies and local preferences improve your browsing experience.');
    }

    /**
     * Render the Careers page for the active theme.
     */
    public function careers(): View
    {
        return $this->renderDynamicPage(['careers', 'career'], 'Careers', 'Open roles, collaboration opportunities, and ways to work together.');
    }

    /**
     * Render a theme-specific page if available, otherwise fall back cleanly to the dynamic layout page.
     *
     * @param array<int, string> $candidateSlugs
     */
    private function renderDynamicPage(array $candidateSlugs, string $fallbackTitle, string $fallbackSubtitle): View
    {
        $activeTheme = $this->getActiveTheme();
        $themeMode = $this->getThemeMode();
        $primarySlug = $candidateSlugs[0];

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $this->getSettings(null, $primarySlug);
        $this->data['services'] = Service::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $this->data['projects'] = Project::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $this->data['skills'] = Skill::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $this->data['blogPosts'] = $this->getBlogPosts($activeTheme);
        $this->data['faqs'] = $this->getFaqs($activeTheme);
        $this->data['galleries'] = Gallery::active()->forTheme($activeTheme)->orderBy('sort_order')->orderByDesc('id')->get();
        $this->data['pricingPlans'] = PricingPlan::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $this->data['testimonials'] = Testimonial::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();

        foreach ($candidateSlugs as $slug) {
            $viewName = "frontend.themes.{$activeTheme}.pages.{$slug}";
            if (view()->exists($viewName)) {
                return view($viewName, $this->data);
            }
        }

        $this->data['pageSlug'] = $primarySlug;
        $this->data['pageTitle'] = $fallbackTitle;
        $this->data['pageSubtitle'] = $fallbackSubtitle;

        return view('frontend.pages.dynamic', $this->data);
    }

    public function themePage(string $slug): View
    {
        $activeTheme = $this->getActiveTheme();
        $themeMode = $this->getThemeMode();
        $viewName = "frontend.themes.{$activeTheme}.pages.{$slug}";

        if (! view()->exists($viewName)) {
            abort(404);
        }

        $this->data['activeTheme'] = $activeTheme;
        $this->data['themeMode'] = $themeMode;
        $this->data['settings'] = $this->getSettings(null, $slug);
        $this->data['services'] = Service::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $this->data['projects'] = Project::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $this->data['skills'] = Skill::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $this->data['blogPosts'] = $this->getBlogPosts($activeTheme);
        $this->data['faqs'] = $this->getFaqs($activeTheme);
        $this->data['galleries'] = Gallery::active()->forTheme($activeTheme)->orderBy('sort_order')->orderByDesc('id')->get();
        $this->data['pricingPlans'] = PricingPlan::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();
        $this->data['testimonials'] = Testimonial::whereIn('theme', ['all', $activeTheme])->orderBy('sort_order')->orderBy('id')->get();

        return view($viewName, $this->data);
    }

    /**
     * Handle contact form submission.
     */
    public function submitContact(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:40',
            'subject' => 'nullable|string|max:150',
            'service_type' => 'nullable|string|max:100',
            'message' => 'required|string|min:5|max:5000',
        ]);

        // Check if this sender's email address has an importance badge or was previously marked important
        $hasImportance = ContactMessage::withTrashed()
            ->where('email', $validated['email'])
            ->where(function ($q) {
                $q->where('is_important', true)->orWhere('type', 'important');
            })
            ->exists();

        $validated['type'] = $hasImportance ? 'important' : 'inbox';
        $validated['is_important'] = $hasImportance;

        $message = ContactMessage::create($validated);

        Notification::record([
            'user_id'    => null,
            'type'       => 'contact',
            'title'      => 'New Contact Message',
            'message'    => "Received new message from {$validated['name']} ({$validated['email']}).",
            'action_url' => route('admin.messages.show', $message->id),
            'icon'       => 'mail',
            'color'      => 'indigo',
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your message has been sent successfully. I will get back to you shortly.',
            ]);
        }

        flash()->success('Thank you! Your message has been sent successfully. I will get back to you shortly.');

        return redirect()->back();
    }

    /**
     * Download or view the user's own uploaded CV / Resume PDF when logged in,
     * falling back to the primary site CV for public visitors.
     */
    public function downloadCv(): BinaryFileResponse|RedirectResponse
    {
        $user = auth()->user() ?? auth()->guard('admin')->user();
        if ($user && ! empty($user->resume_pdf_file) && file_exists(public_path($user->resume_pdf_file))) {
            $userFilename = $user->resume_pdf_name ?: basename($user->resume_pdf_file);

            return response()->download(public_path($user->resume_pdf_file), $userFilename, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        $pdfPath = SiteSetting::get('resume_pdf_file');
        $originalName = SiteSetting::get('resume_pdf_name', 'Curriculum_Vitae.pdf');

        if ($pdfPath && file_exists(public_path($pdfPath))) {
            return response()->download(public_path($pdfPath), $originalName, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        if (file_exists(public_path('resume.pdf'))) {
            return response()->download(public_path('resume.pdf'), $originalName, [
                'Content-Type' => 'application/pdf',
            ]);
        }

        flash()->warning('No CV / Resume document is currently available for download.');

        return redirect()->back();
    }
}
