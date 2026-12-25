<?php

namespace App\Http\Controllers;

use App\Models\Correspondence;
use App\Models\LetterTemplate;
use App\Models\Project;
use App\Models\User;
use App\Services\DocumentNumberService;
use App\Services\DocxTemplateService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CorrespondenceController extends Controller
{
    /**
     * Group tab definitions and their included categories.
     *
     * @return array<string, array{label: string, default_category: string, categories: array<int, string>}>
     */
    public static function groups(): array
    {
        return [
            'all' => [
                'label' => 'All Records',
                'default_category' => Correspondence::CAT_PROJECT_LETTER,
                'categories' => array_keys(Correspondence::categoryLabels()),
            ],
            'project' => [
                'label' => 'Project',
                'default_category' => Correspondence::CAT_PROJECT_LETTER,
                'categories' => [
                    Correspondence::CAT_PROJECT_LETTER,
                    Correspondence::CAT_PROJECT_GENERAL,
                    Correspondence::CAT_PROJECT_DIRECTIVE,
                    Correspondence::CAT_PROJECT_MEMO,
                ],
            ],
            'tender' => [
                'label' => 'Tender',
                'default_category' => Correspondence::CAT_TENDER,
                'categories' => [
                    Correspondence::CAT_TENDER,
                ],
            ],
            'legal' => [
                'label' => 'Project Legal',
                'default_category' => Correspondence::CAT_AGREEMENT,
                'categories' => [
                    Correspondence::CAT_AGREEMENT,
                    Correspondence::CAT_CONTRACT,
                    Correspondence::CAT_PRACTICAL_COMPLETION,
                    Correspondence::CAT_MAINTENANCE_COMPLETION,
                    Correspondence::CAT_FINAL_COMPLETION,
                ],
            ],
            'office' => [
                'label' => 'Office Letter',
                'default_category' => Correspondence::CAT_OFFICE_GENERAL,
                'categories' => [
                    Correspondence::CAT_OFFICE_GENERAL,
                    Correspondence::CAT_OFFICE_FINANCE,
                    Correspondence::CAT_OFFICE_HRD,
                    Correspondence::CAT_OFFICE_ISO,
                ],
            ],
            'submittals' => [
                'label' => 'Submittals',
                'default_category' => Correspondence::CAT_SUBMITTAL_SS,
                'categories' => [
                    Correspondence::CAT_SUBMITTAL_SS,
                    Correspondence::CAT_SUBMITTAL_SD,
                    Correspondence::CAT_SUBMITTAL_MS,
                    Correspondence::CAT_SUBMITTAL_ADM,
                ],
            ],
        ];
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $groups = self::groups();
        $activeGroup = array_key_exists((string) $request->query('group'), $groups)
            ? (string) $request->query('group')
            : 'all';

        $query = Correspondence::query()->with('user:id,name,initials');

        if ($activeGroup !== 'all') {
            $query->whereIn('category', $groups[$activeGroup]['categories']);
        }

        if ($request->filled('category') && array_key_exists((string) $request->category, Correspondence::categoryLabels())) {
            $query->where('category', (string) $request->category);
        }

        if ($request->filled('project_code')) {
            $query->where('project_code', (string) $request->project_code);
        }

        if ($request->filled('initials')) {
            $query->where('creator_initials', strtoupper(trim((string) $request->initials)));
        }

        if ($request->filled('state')) {
            match ($request->state) {
                'active' => $query->where('is_void', false),
                'void' => $query->where('is_void', true),
                'outstanding' => $query->where('is_void', false)->where('track_status', 'OUTSTANDING'),
                'completed' => $query->where('is_void', false)->where('track_status', 'COMPLETED'),
                default => null,
            };
        }

        if ($request->filled('start_date')) {
            $query->whereDate('document_date', '>=', (string) $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('document_date', '<=', (string) $request->end_date);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function (Builder $q) use ($search) {
                $q->where('reference_no', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('attention', 'like', "%{$search}%")
                    ->orWhere('project_code', 'like', "%{$search}%")
                    ->orWhere('contractor_name', 'like', "%{$search}%")
                    ->orWhere('creator_initials', 'like', "%{$search}%");
            });
        }

        $correspondences = $query
            ->orderByDesc('document_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $itemsPayload = $correspondences->getCollection()->mapWithKeys(function (Correspondence $c) use ($user) {
            return [$c->id => $this->formatPayload($c, $user)];
        });

        $generatedPayload = null;
        if (session()->has('generated_correspondence_id')) {
            $gen = Correspondence::with('user:id,name,initials')->find(session('generated_correspondence_id'));
            if ($gen) {
                $generatedPayload = $this->formatPayload($gen, $user);
            }
        }

        $activeProjects = Project::query()
            ->where('is_active', true)
            ->with(['contractors' => fn ($q) => $q->where('is_active', true)->select('id', 'project_id', 'name')])
            ->orderBy('code')
            ->get(['id', 'code', 'client_name'])
            ->map(fn (Project $p) => [
                'id' => (string) $p->id,
                'code' => $p->code,
                'client_name' => $p->client_name ?? '',
                'contractors' => $p->contractors->pluck('name')->values()->all(),
            ])
            ->values();

        $docxTemplates = LetterTemplate::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'file_name', 'category_hint'])
            ->filter(fn (LetterTemplate $t) => str_ends_with(strtolower($t->file_name), '.docx'))
            ->map(fn (LetterTemplate $t) => [
                'id' => $t->id,
                'name' => $t->name,
                'category_hint' => $t->category_hint ?? '',
            ])
            ->values();

        $summary = [
            'today_total' => Correspondence::whereDate('document_date', today())->where('is_void', false)->count(),
            'my_this_month' => Correspondence::where('user_id', $user->id)
                ->whereYear('document_date', now()->year)
                ->whereMonth('document_date', now()->month)
                ->where('is_void', false)
                ->count(),
            'open_directives' => Correspondence::where('category', Correspondence::CAT_PROJECT_DIRECTIVE)
                ->where('track_status', 'OUTSTANDING')
                ->where('is_void', false)
                ->count(),
            'active_projects' => $activeProjects->count(),
        ];

        return view('correspondence.index', [
            'correspondences' => $correspondences,
            'itemsPayload' => $itemsPayload,
            'generatedPayload' => $generatedPayload,
            'groups' => $groups,
            'activeGroup' => $activeGroup,
            'categoryLabels' => Correspondence::categoryLabels(),
            'activeProjects' => $activeProjects,
            'docxTemplates' => $docxTemplates,
            'summary' => $summary,
        ]);
    }

    public function store(Request $request, DocumentNumberService $numberService)
    {
        $validCategories = array_keys(Correspondence::categoryLabels());
        $category = (string) $request->input('category');
        $needsProject = in_array($category, DocumentNumberService::PROJECT_REQUIRED_CATEGORIES, true);

        $validated = $request->validate([
            'category' => ['required', 'string', Rule::in($validCategories)],
            'project_id' => [
                $needsProject ? 'required' : 'nullable',
                'integer',
                Rule::exists('projects', 'id')->where('is_active', true),
            ],
            'document_date' => ['required', 'date'],
            'delivery_method' => ['nullable', 'string', 'max:30'],
            'contractor_name' => ['nullable', 'string', 'max:200'],
            'attention' => ['nullable', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:2000'],
            'track_status' => ['nullable', 'string', 'max:30'],
            'external_ref' => ['nullable', 'string', 'max:180'],
            'incoming_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'return_group' => ['nullable', 'string'],
        ], [
            'project_id.required' => 'Please choose an active Project for this reference type.',
            'project_id.exists' => 'Selected project is invalid or archived.',
        ]);

        $created = $numberService->generate($request->user(), $validated);

        $returnGroup = array_key_exists((string) ($validated['return_group'] ?? ''), self::groups())
            ? (string) $validated['return_group']
            : $this->resolveGroupForCategory($created->category);

        return redirect()
            ->route('correspondence.index', ['group' => $returnGroup])
            ->with('generated_correspondence_id', $created->id)
            ->with('success', "Reference number \"{$created->reference_no}\" generated successfully.");
    }

    public function update(Request $request, Correspondence $correspondence)
    {
        abort_unless($correspondence->canBeManagedBy($request->user()), 403);

        if ($correspondence->is_void) {
            return redirect()
                ->back()
                ->withErrors(['correspondence' => 'Voided reference numbers are locked and cannot be edited.']);
        }

        $validated = $request->validate([
            'delivery_method' => ['nullable', 'string', 'max:30'],
            'contractor_name' => ['nullable', 'string', 'max:200'],
            'attention' => ['nullable', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:2000'],
            'track_status' => ['nullable', 'string', 'max:30'],
            'external_ref' => ['nullable', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $payload = [
            'delivery_method' => filled($validated['delivery_method'] ?? null) ? trim((string) $validated['delivery_method']) : null,
            'contractor_name' => filled($validated['contractor_name'] ?? null) ? trim((string) $validated['contractor_name']) : null,
            'attention' => filled($validated['attention'] ?? null) ? trim((string) $validated['attention']) : null,
            'subject' => trim((string) $validated['subject']),
            'external_ref' => filled($validated['external_ref'] ?? null) ? trim((string) $validated['external_ref']) : null,
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
        ];

        if ($correspondence->category === Correspondence::CAT_PROJECT_DIRECTIVE) {
            if (in_array($validated['track_status'] ?? '', ['OUTSTANDING', 'COMPLETED'], true)) {
                $payload['track_status'] = $validated['track_status'];
            }
        } elseif (str_starts_with($correspondence->category, 'submittal_')) {
            if (in_array($validated['track_status'] ?? '', ['A', 'B', 'C'], true)) {
                $payload['track_status'] = $validated['track_status'];
            }
        }

        $correspondence->update($payload);

        return redirect()
            ->back()
            ->with('success', "Details for \"{$correspondence->reference_no}\" updated successfully.");
    }

    public function void(Request $request, Correspondence $correspondence)
    {
        abort_unless($correspondence->canBeManagedBy($request->user()), 403);

        if ($correspondence->is_void) {
            return redirect()
                ->back()
                ->withErrors(['correspondence' => 'This reference number has already been marked as VOID.']);
        }

        $validated = $request->validate([
            'void_reason' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'void_reason.required' => 'Please enter a brief reason for voiding this reference number.',
        ]);

        $correspondence->update([
            'is_void' => true,
            'void_reason' => trim($validated['void_reason']),
            'voided_at' => now(),
            'voided_by' => $request->user()->id,
        ]);

        return redirect()
            ->back()
            ->with('success', "Reference number \"{$correspondence->reference_no}\" has been marked as VOID.");
    }

    public function downloadFilledTemplate(
        Request $request,
        Correspondence $correspondence,
        LetterTemplate $template,
        DocxTemplateService $docxService
    ) {
        if ($correspondence->is_void) {
            abort(403, 'Cannot generate document draft for a voided reference number.');
        }

        $tempPath = $docxService->generateFilledDocx($template, $correspondence, $request->user());

        if (! $tempPath || ! is_file($tempPath)) {
            return redirect()
                ->back()
                ->withErrors(['template' => 'Unable to pre-fill this template. Ensure the template is an active .docx file.']);
        }

        $safeRef = preg_replace('/[^A-Za-z0-9\-_.]/', '-', $correspondence->reference_no) ?: 'Draft';
        $downloadName = "{$safeRef}_{$template->file_name}";

        return response()->download($tempPath, $downloadName)->deleteFileAfterSend(true);
    }

    private function resolveGroupForCategory(string $category): string
    {
        foreach (self::groups() as $groupKey => $meta) {
            if ($groupKey === 'all') {
                continue;
            }
            if (in_array($category, $meta['categories'], true)) {
                return $groupKey;
            }
        }

        return 'all';
    }

    /**
     * @return array<string, mixed>
     */
    private function formatPayload(Correspondence $c, User $viewer): array
    {
        return [
            'id' => $c->id,
            'category' => $c->category,
            'category_label' => $c->categoryLabel(),
            'sequence_number' => $c->sequence_number,
            'reference_no' => $c->reference_no,
            'project_code' => $c->project_code ?? '',
            'client_name' => $c->client_name ?? '',
            'contractor_name' => $c->contractor_name ?? '',
            'document_date' => $c->document_date?->format('Y-m-d') ?? '',
            'date_formatted' => $c->document_date?->format('d M Y') ?? '-',
            'incoming_date_formatted' => $c->incoming_date?->format('d M Y') ?? '',
            'delivery_method' => $c->delivery_method ?? '',
            'attention' => $c->attention ?? '',
            'subject' => $c->subject,
            'track_status' => $c->track_status ?? '',
            'external_ref' => $c->external_ref ?? '',
            'notes' => $c->notes ?? '',
            'creator_initials' => $c->creator_initials ?? '-',
            'creator_name' => $c->user?->name ?? ($c->is_legacy ? 'Legacy VB.NET Record' : '-'),
            'is_void' => (bool) $c->is_void,
            'void_reason' => $c->void_reason ?? '',
            'voided_at_formatted' => $c->voided_at?->format('d M Y, H:i') ?? '',
            'is_legacy' => (bool) $c->is_legacy,
            'can_manage' => $c->canBeManagedBy($viewer),
            'mailto_url' => $c->mailtoUrl($viewer->name),
            'outlook_web_url' => $c->outlookWebUrl($viewer->name),
            'reply_snippet' => $c->buildReplySnippet(),
            'archive_filename' => $c->suggestedArchiveFilename(),
        ];
    }
}
