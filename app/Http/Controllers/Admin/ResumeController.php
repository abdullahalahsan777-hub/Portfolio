<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\ResumeItem;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function index(Request $request): View
    {
        $activeTheme = SiteSetting::getActiveTheme();
        $selectedTheme = $request->get('theme', $activeTheme);

        $education = ResumeItem::where('type', 'education')->orderBy('theme')->orderBy('sort_order')->get();
        $experience = ResumeItem::where('type', 'experience')->orderBy('theme')->orderBy('sort_order')->get();

        $this->data['education'] = $education;
        $this->data['experience'] = $experience;
        $this->data['activeTheme'] = $activeTheme;
        $this->data['selectedTheme'] = $selectedTheme;
        $this->data['themeFilter'] = $selectedTheme;

        return view('admin.resume.index', $this->data);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:education,experience',
            'title' => 'required|string|max:150',
            'institution' => 'nullable|string|max:150',
            'company' => 'nullable|string|max:150',
            'period' => 'required|string|max:100',
            'grade' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'theme' => ['required', 'string', \App\Models\SiteSetting::getAllowedThemesRule(true)],
            'sort_order' => 'nullable|integer',
        ]);

        if (!$request->filled('sort_order')) {
            unset($validated['sort_order']);
        }

        // Synchronize organization field if one is provided
        if (!empty($validated['institution']) && empty($validated['company'])) {
            $validated['company'] = $validated['institution'];
        } elseif (!empty($validated['company']) && empty($validated['institution'])) {
            $validated['institution'] = $validated['company'];
        }

        $resume = ResumeItem::create($validated);
        $typeLabel = ucfirst($resume->type ?? 'Experience');
        $org = $resume->company ?: $resume->institution;
        $orgSuffix = $org ? " at '{$org}'" : "";

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'resume',
            'title' => "{$typeLabel} Created: {$resume->title}",
            'message' => "{$typeLabel} '{$resume->title}'{$orgSuffix} was added to resume.",
            'action_url' => route('admin.resume.index', ['edit' => $resume->id, 'theme' => $resume->theme]),
            'icon' => 'folder',
            'color' => 'cyan',
        ]);

        flash()->success(ucfirst($validated['type']) . ' item added successfully.');

        return redirect()->route('admin.resume.index', ['theme' => $resume->theme]);
    }

    public function update(Request $request, ResumeItem $resume): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:education,experience',
            'title' => 'required|string|max:150',
            'institution' => 'nullable|string|max:150',
            'company' => 'nullable|string|max:150',
            'period' => 'required|string|max:100',
            'grade' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'theme' => ['required', 'string', \App\Models\SiteSetting::getAllowedThemesRule(true)],
            'sort_order' => 'nullable|integer',
        ]);

        if (!$request->filled('sort_order')) {
            unset($validated['sort_order']);
        }

        // Synchronize organization field if one is provided
        if (!empty($validated['institution']) && empty($validated['company'])) {
            $validated['company'] = $validated['institution'];
        } elseif (!empty($validated['company']) && empty($validated['institution'])) {
            $validated['institution'] = $validated['company'];
        }

        $resume->update($validated);
        $typeLabel = ucfirst($resume->type ?? 'Experience');

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'resume',
            'title' => "{$typeLabel} Updated: {$resume->title}",
            'message' => "{$typeLabel} '{$resume->title}' was modified.",
            'action_url' => route('admin.resume.index', ['edit' => $resume->id, 'theme' => $resume->theme]),
            'icon' => 'folder',
            'color' => 'cyan',
        ]);

        flash()->success(ucfirst($resume->type) . ' item updated successfully.');

        return redirect()->route('admin.resume.index', ['theme' => $resume->theme]);
    }

    public function destroy(ResumeItem $resume): RedirectResponse
    {
        $typeLabel = ucfirst($resume->type ?? 'Experience');
        $title = $resume->title;
        $theme = $resume->theme;
        $resume->delete();

        Notification::record([
            'user_id' => Auth::id(),
            'type' => 'resume',
            'title' => "{$typeLabel} Deleted: {$title}",
            'message' => "{$typeLabel} '{$title}' was removed from resume.",
            'action_url' => route('admin.resume.index'),
            'icon' => 'folder',
            'color' => 'rose',
        ]);

        flash()->delete($typeLabel . ' item deleted successfully.');

        return redirect()->route('admin.resume.index', ['theme' => $theme]);
    }

    /**
     * Upload or replace CV / Resume PDF file.
     */
    public function uploadPdf(Request $request): RedirectResponse
    {
        $request->validate([
            'resume_pdf' => 'required|file|mimes:pdf|max:25600', // max 25MB PDF
        ], [
            'resume_pdf.required' => 'Please select a PDF file to upload.',
            'resume_pdf.mimes' => 'The selected file must be a valid PDF document (.pdf).',
            'resume_pdf.max' => 'The PDF file size must not exceed 25MB.',
        ]);

        $file = $request->file('resume_pdf');
        $originalName = $file->getClientOriginalName();
        $fileSize = $file->getSize();

        // Human readable size
        $formattedSize = $fileSize >= 1048576 
            ? round($fileSize / 1048576, 2) . ' MB' 
            : round($fileSize / 1024, 1) . ' KB';

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $oldUserPdf = $user->resume_pdf_file;

        $relativePath = uploadFile($file, "uploads/resume/user_{$user->id}", 'cv');
        if (! $relativePath) {
            flash()->danger('Failed to upload PDF resume file.');

            return redirect()->back();
        }

        // Remove only this user's previous PDF file
        if ($oldUserPdf && $oldUserPdf !== $relativePath && file_exists(public_path($oldUserPdf))) {
            @unlink(public_path($oldUserPdf));
        }

        $now = now();
        $user->update([
            'resume_pdf_file' => $relativePath,
            'resume_pdf_name' => $originalName,
            'resume_pdf_size' => $formattedSize,
            'resume_pdf_updated_at' => $now,
        ]);

        // Keep public site fallback synced only for the Superadmin owner
        if ($user->isSuperAdmin()) {
            try {
                copy(public_path($relativePath), public_path('resume.pdf'));
            } catch (\Throwable $e) {
                // continue even if copy fails
            }

            SiteSetting::set('resume_pdf_file', $relativePath, 'resume');
            SiteSetting::set('resume_pdf_name', $originalName, 'resume');
            SiteSetting::set('resume_pdf_size', $formattedSize, 'resume');
            SiteSetting::set('resume_pdf_updated_at', $now->toDateTimeString(), 'resume');
        }

        \App\Models\Notification::record([
            'user_id' => $user->id,
            'type' => 'resume',
            'title' => 'Personal CV Uploaded',
            'message' => "{$user->name} ({$user->email}) uploaded a new resume PDF named \"{$originalName}\" ({$formattedSize}) to their personal profile. This file is now the active CV downloaded when signed in to this account." . ($user->isSuperAdmin() ? ' Because this was uploaded by a Superadmin, it also updates the public guest Download CV file.' : ''),
            'action_url' => route('admin.account'),
            'icon' => 'folder',
            'color' => 'emerald',
        ]);

        flash()->success('Your CV / Resume PDF "' . $originalName . '" (' . $formattedSize . ') uploaded successfully!');

        return redirect()->back();
    }

    /**
     * Delete or reset the authenticated user's uploaded CV / Resume PDF.
     */
    public function deletePdf(): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $pdfPath = $user->resume_pdf_file;
        if ($pdfPath && file_exists(public_path($pdfPath))) {
            @unlink(public_path($pdfPath));
        }

        $user->update([
            'resume_pdf_file' => null,
            'resume_pdf_name' => null,
            'resume_pdf_size' => null,
            'resume_pdf_updated_at' => null,
        ]);

        if ($user->isSuperAdmin()) {
            SiteSetting::set('resume_pdf_file', '', 'resume');
            SiteSetting::set('resume_pdf_name', '', 'resume');
            SiteSetting::set('resume_pdf_size', '', 'resume');
            SiteSetting::set('resume_pdf_updated_at', '', 'resume');
        }

        \App\Models\Notification::record([
            'user_id' => $user->id,
            'type' => 'resume',
            'title' => 'Personal CV Removed',
            'message' => "{$user->name} ({$user->email}) deleted their uploaded resume PDF from their account. No other user's resume was affected. A new PDF can be uploaded at any time from Account Settings.",
            'action_url' => route('admin.account'),
            'icon' => 'folder',
            'color' => 'rose',
        ]);

        flash()->delete('Uploaded CV / Resume PDF removed successfully.');

        return redirect()->back();
    }
}
