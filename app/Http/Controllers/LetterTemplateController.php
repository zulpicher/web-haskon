<?php

namespace App\Http\Controllers;

use App\Models\LetterTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LetterTemplateController extends Controller
{
    public function index()
    {
        $templates = LetterTemplate::query()
            ->with('uploader:id,name')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('correspondence.templates.index', compact('templates'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_hint' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
            'file' => ['required', 'file', 'max:10240', 'mimes:docx,doc,xlsx,xls,pdf'],
        ]);

        $uploadedFile = $request->file('file');
        $originalName = $uploadedFile->getClientOriginalName();
        $storedPath = $uploadedFile->store('letter-templates', 'local');

        $baseSlug = Str::slug($validated['name']) ?: 'template';
        $uniqueSlug = $baseSlug . '-' . Str::lower(Str::random(5));

        LetterTemplate::create([
            'name' => trim($validated['name']),
            'slug' => $uniqueSlug,
            'category_hint' => filled($validated['category_hint'] ?? null) ? trim((string) $validated['category_hint']) : null,
            'description' => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
            'file_path' => $storedPath,
            'file_name' => $originalName,
            'file_mime' => $uploadedFile->getClientMimeType(),
            'file_size' => (int) $uploadedFile->getSize(),
            'is_active' => true,
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('correspondence.templates.index')
            ->with('success', "Template \"{$validated['name']}\" uploaded successfully.");
    }

    public function download(LetterTemplate $template)
    {
        if (! Storage::disk('local')->exists($template->file_path)) {
            return redirect()
                ->back()
                ->withErrors(['template' => 'Template file could not be found on server storage.']);
        }

        return Storage::disk('local')->download($template->file_path, $template->file_name);
    }

    public function destroy(Request $request, LetterTemplate $template)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $name = $template->name;

        if (Storage::disk('local')->exists($template->file_path)) {
            Storage::disk('local')->delete($template->file_path);
        }

        $template->delete();

        return redirect()
            ->route('correspondence.templates.index')
            ->with('success', "Template \"{$name}\" removed.");
    }
}
