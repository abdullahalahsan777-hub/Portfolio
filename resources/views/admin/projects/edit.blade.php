@extends('admin.layout')

@section('title', 'Edit Project')
@section('page_title', 'Edit Project')
@section('page_subtitle', 'Group: Website')

@section('content')
    <div class="w-full space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h1 class="text-xl font-bold text-white">Edit: {{ $project->title }}</h1>
            <a href="{{ route('admin.projects.index') }}"
                class="text-xs text-slate-400 hover:text-white inline-flex items-center gap-1.5">&larr; Back to
                Projects</a>
        </div>

        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data"
            class="p-4 sm:p-6 lg:p-8 rounded-3xl bg-[#09101d] border border-white/10 shadow-xl space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-mono text-slate-400 mb-1">Project Title *</label>
                <input type="text" name="title" required value="{{ old('title', $project->title) }}"
                    placeholder="e.g. Nordic Living Store"
                    class="w-full px-4 py-2.5 rounded-xl bg-black/40 border border-white/10 text-white text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-mono text-slate-400 mb-1">Subtitle / Impact Summary</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $project->subtitle) }}"
                        placeholder="e.g. High-conversion shopping experience"
                        class="w-full px-4 py-2.5 rounded-xl bg-black/40 border border-white/10 text-white text-sm focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-mono text-slate-400 mb-1">Display Theme</label>
                    <select name="theme"
                        class="w-full px-3 py-2 rounded-xl bg-black/40 border border-white/10 text-white text-xs">
                        <option value="all" {{ $project->theme === 'all' ? 'selected' : '' }}>All Themes</option>
                        <option value="developer" {{ $project->theme === 'developer' ? 'selected' : '' }}>Developer</option>
                        <option value="graphic_designer" {{ $project->theme === 'graphic_designer' ? 'selected' : '' }}>
                            Graphic Designer</option>
                        <option value="uiux_designer" {{ $project->theme === 'uiux_designer' ? 'selected' : '' }}>UI/UX
                            Designer</option>
                        <option value="app_developer" {{ $project->theme === 'app_developer' ? 'selected' : '' }}>App
                            Developer</option>
                        <option value="app_software_developer"
                            {{ $project->theme === 'app_software_developer' ? 'selected' : '' }}>App &amp; Software
                            Developer</option>
                        <option value="digital_designer_illustrator"
                            {{ $project->theme === 'digital_designer_illustrator' ? 'selected' : '' }}>Digital Designer
                            &amp; Illustrator</option>
                        <option value="laravel_developer" {{ $project->theme === 'laravel_developer' ? 'selected' : '' }}>
                            Full-Stack Laravel Developer</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">Category * (Select or Type
                        New)</label>
                    <div class="relative custom-category-wrapper">
                        <select name="category" id="projectCategorySelect" required
                            class="select2-category-tags no-select2 w-full px-4 py-2.5 rounded-xl bg-[#0d1627] border border-white/10 text-white text-sm focus:outline-none focus:border-cyan-500 transition-colors"
                            data-placeholder="Select or type a category...">
                            @php
                                $categoryOptions = collect($categories ?? \App\Models\Project::getCategories())
                                    ->push($project->category)
                                    ->map(fn($c) => trim($c))
                                    ->filter()
                                    ->unique()
                                    ->sort()
                                    ->values();
                                $quickPills = collect($quickCategories ?? \App\Models\Project::getQuickCategories());
                                $selectedCat = old('category', $project->category);
                            @endphp
                            @foreach ($categoryOptions as $cat)
                                <option value="{{ $cat }}" {{ $selectedCat === $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Quick Category Pills -->
                    @if ($quickPills->isNotEmpty())
                        <div class="flex items-center gap-1.5 flex-nowrap overflow-hidden mt-2.5 max-w-full">
                            <span
                                class="text-[10px] font-mono text-slate-500 uppercase tracking-wider shrink-0">Quick:</span>
                            @foreach ($quickPills as $pill)
                                <button type="button"
                                    onclick="setSelectCategory('projectCategorySelect', '{{ addslashes($pill) }}')"
                                    title="{{ $pill }}"
                                    class="whitespace-nowrap shrink-0 px-2.5 py-1 rounded-full text-[10px] font-mono bg-white/5 hover:bg-cyan-500/20 text-slate-400 hover:text-cyan-300 border border-white/10 hover:border-cyan-500/30 transition-all cursor-pointer">
                                    {{ $pill }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                    @error('category')
                        <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tags / Technologies -->
                <div>
                    <label class="block text-xs font-mono text-slate-300 font-semibold mb-1.5">
                        Tags / Technologies <span class="text-slate-500 font-normal text-[11px]">(Press Enter or Comma to
                            add)</span>
                    </label>
                    <div
                        class="tags-input-widget relative w-full min-h-[42px] px-3.5 py-1.5 rounded-xl bg-[#0d1627] border border-white/10 hover:border-white/20 text-white text-sm focus-within:border-cyan-500 transition-colors cursor-text flex items-center">
                        <div class="tag-pills-box flex flex-wrap items-center gap-1.5 w-full">
                            <input type="text"
                                class="tag-text-input flex-1 min-w-[120px] bg-transparent border-0 outline-none text-white text-sm font-mono placeholder:text-slate-500 focus:outline-none focus:ring-0 p-0.5"
                                placeholder="Type tag & press Enter or comma..."
                                data-default-placeholder="Type tag & press Enter or comma..." autocomplete="off">
                        </div>

                        <input type="hidden" name="tags" id="project_tags_input"
                            value="{{ old('tags', $project->tags) }}">
                    </div>
                    @error('tags')
                        <p class="text-[11px] text-rose-400 mt-1 font-mono">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Project Showcase Image (Upload / Replace / URL / Live Preview) -->
            <div class="p-5 rounded-2xl bg-[#060b13] border border-white/10 space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-white/5">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                        <label class="text-xs font-mono font-bold uppercase tracking-wider text-indigo-300">Project Showcase
                            Image</label>
                    </div>
                    <span class="text-[10px] font-mono text-slate-500">Upload a new image to replace current or update the
                        URL</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                    <!-- Live Image Preview Box -->
                    <div class="md:col-span-4 lg:col-span-3">
                        <a id="project_image_preview_link"
                            href="{{ $project->image_url ?? '#' }}"
                            @if (!empty($project->image_url)) data-lightbox="project-edit" @endif
                            data-title="{{ $project->title }}"
                            class="relative w-full aspect-video sm:aspect-square md:aspect-video rounded-xl bg-[#09101d] border border-white/10 flex items-center justify-center overflow-hidden group shadow-inner">
                            <span id="preview_badge"
                                class="absolute top-2 left-2 z-10 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-black/70 text-slate-300 backdrop-blur border border-white/10">
                                {{ !empty($project->image_url) ? 'Current Image' : 'No Image' }}
                            </span>

                            <img id="project_image_preview" src="{{ $project->image_url ?? '' }}"
                                alt="{{ $project->title }}"
                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105 {{ !empty($project->image_url) ? '' : 'hidden' }}">

                            <div id="preview_placeholder"
                                class="text-center p-4 {{ !empty($project->image_url) ? 'hidden' : '' }}">
                                <svg class="w-10 h-10 mx-auto text-slate-600 mb-1" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[11px] font-mono text-slate-500 block">No Image Preview</span>
                            </div>
                        </a>
                    </div>

                    <!-- Input Controls: File Upload & URL -->
                    <div class="md:col-span-8 lg:col-span-9 space-y-3.5">
                        <!-- Option A: File Upload / Replace -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-mono text-slate-300 font-semibold">
                                    {{ !empty($project->image_url) ? 'Upload New Image File (Replaces Current Image)' : 'Upload Image File' }}
                                </label>
                                <span class="text-[10px] font-mono text-slate-500">JPG, PNG, WEBP, GIF, SVG (Max:
                                    5MB)</span>
                            </div>
                            <input type="file" name="image" id="project_image_file" accept="image/*"
                                onchange="handleProjectImageFile(this)"
                                class="w-full px-3 py-2 rounded-xl bg-black/40 border border-white/10 text-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600/30 file:text-indigo-300 hover:file:bg-indigo-600/50 cursor-pointer">
                        </div>

                        <!-- Divider -->
                        <div class="flex items-center gap-3">
                            <div class="flex-1 h-px bg-white/10"></div>
                            <span
                                class="text-[10px] font-mono text-slate-500 uppercase tracking-wider font-semibold">OR</span>
                            <div class="flex-1 h-px bg-white/10"></div>
                        </div>

                        <!-- Option B: Image URL -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-mono text-slate-300 font-semibold">Image URL (Direct /
                                    External CDN)</label>
                                <button type="button" onclick="clearProjectImage()"
                                    class="text-[10px] font-mono text-rose-400 hover:text-rose-300 transition-colors">Clear</button>
                            </div>
                            <input type="text" name="image_url" id="project_image_url_input"
                                value="{{ old('image_url', $project->getRawOriginal('image_url') ?? '') }}"
                                placeholder="https://images.unsplash.com/... or /images/..."
                                oninput="handleProjectImageUrl(this.value)"
                                class="w-full px-4 py-2.5 rounded-xl bg-black/40 border border-white/10 text-white text-xs font-mono focus:outline-none focus:border-indigo-500 transition-colors">
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-mono text-slate-400 mb-1">Description</label>
                <textarea name="description" rows="5" data-height="220" placeholder="Case study overview..."
                    class="summernote w-full px-4 py-2.5 rounded-xl bg-black/40 border border-white/10 text-white text-sm focus:outline-none focus:border-indigo-500">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="pt-4 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 border-t border-white/10">
                <a href="{{ route('admin.projects.index') }}"
                    class="w-full sm:w-auto px-4 py-2.5 rounded-xl text-xs text-slate-400 hover:text-white text-center">Cancel</a>
                <button type="submit"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg text-center">Update
                    Project</button>
            </div>
        </form>
    </div>

    <!-- Live Image Preview Script -->
    <script>
        const defaultImage = "{{ $project->image_url ?? '' }}";

        function setProjectPreviewLightbox(src) {
            const link = document.getElementById('project_image_preview_link');
            if (!link) return;
            if (src) {
                link.href = src;
                link.setAttribute('data-lightbox', 'project-edit');
            } else {
                link.href = '#';
                link.removeAttribute('data-lightbox');
            }
        }

        function handleProjectImageFile(input) {
            const previewImg = document.getElementById('project_image_preview');
            const placeholder = document.getElementById('preview_placeholder');
            const badge = document.getElementById('preview_badge');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    setProjectPreviewLightbox(e.target.result);
                    badge.textContent = 'New File to Upload';
                    badge.className =
                        'absolute top-2 left-2 z-10 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-500/80 text-white backdrop-blur shadow border border-emerald-400/30';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function handleProjectImageUrl(val) {
            const fileInput = document.getElementById('project_image_file');
            const previewImg = document.getElementById('project_image_preview');
            const placeholder = document.getElementById('preview_placeholder');
            const badge = document.getElementById('preview_badge');

            if (!fileInput.files.length) {
                const trimmed = val.trim();
                if (trimmed) {
                    previewImg.src = trimmed;
                    previewImg.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    setProjectPreviewLightbox(trimmed);
                    badge.textContent = 'URL Preview';
                    badge.className =
                        'absolute top-2 left-2 z-10 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-indigo-500/80 text-white backdrop-blur shadow border border-indigo-400/30';
                } else if (defaultImage) {
                    previewImg.src = defaultImage;
                    previewImg.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    setProjectPreviewLightbox(defaultImage);
                    badge.textContent = 'Current Image';
                    badge.className =
                        'absolute top-2 left-2 z-10 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-black/70 text-slate-300 backdrop-blur border border-white/10';
                } else {
                    previewImg.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                    setProjectPreviewLightbox('');
                    badge.textContent = 'No Image';
                    badge.className =
                        'absolute top-2 left-2 z-10 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-black/70 text-slate-500 backdrop-blur border border-white/10';
                }
            }
        }

        function clearProjectImage() {
            const fileInput = document.getElementById('project_image_file');
            const urlInput = document.getElementById('project_image_url_input');
            const previewImg = document.getElementById('project_image_preview');
            const placeholder = document.getElementById('preview_placeholder');
            const badge = document.getElementById('preview_badge');

            fileInput.value = '';
            urlInput.value = '';
            previewImg.src = '';
            previewImg.classList.add('hidden');
            placeholder.classList.remove('hidden');
            setProjectPreviewLightbox('');
            badge.textContent = 'No Image';
            badge.className =
                'absolute top-2 left-2 z-10 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-black/70 text-slate-500 backdrop-blur border border-white/10';
        }

        // Handle broken preview URLs gracefully
        document.getElementById('project_image_preview')?.addEventListener('error', function() {
            const placeholder = document.getElementById('preview_placeholder');
            const badge = document.getElementById('preview_badge');
            this.classList.add('hidden');
            placeholder.classList.remove('hidden');
            badge.textContent = 'Invalid Image URL';
            badge.className =
                'absolute top-2 left-2 z-10 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-rose-500/80 text-white backdrop-blur border border-rose-400/30';
        });
    </script>
@endsection
