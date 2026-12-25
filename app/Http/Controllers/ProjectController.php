<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectContractor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $query = Project::query()
            ->with('contractors:id,project_id,name,is_active')
            ->withCount('correspondences');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function (Builder $q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('client_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('contractors', fn (Builder $cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $status = (string) $request->query('status', 'active');
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'archived') {
            $query->where('is_active', false);
        }

        $projects = $query
            ->orderByDesc('is_active')
            ->orderBy('code')
            ->paginate(20)
            ->withQueryString();

        $projectsPayload = $projects->getCollection()->mapWithKeys(function (Project $p) {
            return [
                $p->id => [
                    'id' => $p->id,
                    'code' => $p->code,
                    'client_name' => $p->client_name ?? '',
                    'description' => $p->description ?? '',
                    'is_active' => $p->is_active ? '1' : '0',
                    'contractors_text' => $p->contractors->pluck('name')->implode("\n"),
                    'correspondences_count' => (int) $p->correspondences_count,
                ],
            ];
        });

        $stats = [
            'active' => Project::where('is_active', true)->count(),
            'archived' => Project::where('is_active', false)->count(),
            'contractors' => ProjectContractor::count(),
        ];

        return view('correspondence.projects.index', compact('projects', 'projectsPayload', 'stats', 'status'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $request->merge([
            'code' => Project::normalizeCode((string) $request->input('code')),
        ]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100', Rule::unique('projects', 'code')],
            'client_name' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:255'],
            'contractors_text' => ['nullable', 'string', 'max:2000'],
        ], [
            'code.unique' => 'This Project Code already exists in Master Projects.',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $project = Project::create([
                'code' => $validated['code'],
                'client_name' => filled($validated['client_name'] ?? null) ? trim((string) $validated['client_name']) : null,
                'description' => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
                'is_active' => true,
                'created_by' => $request->user()->id,
            ]);

            $this->syncContractorsFromText($project, $validated['contractors_text'] ?? '');
        });

        return redirect()
            ->route('correspondence.projects.index')
            ->with('success', "Master Project \"{$validated['code']}\" created successfully.");
    }

    public function update(Request $request, Project $project)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $hasHistory = $project->correspondences()->exists();

        if (! $hasHistory && $request->filled('code')) {
            $request->merge([
                'code' => Project::normalizeCode((string) $request->input('code')),
            ]);
        } else {
            $request->merge(['code' => $project->code]);
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100', Rule::unique('projects', 'code')->ignore($project->id)],
            'client_name' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'contractors_text' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($project, $validated, $hasHistory) {
            $project->update([
                'code' => $hasHistory ? $project->code : $validated['code'],
                'client_name' => filled($validated['client_name'] ?? null) ? trim((string) $validated['client_name']) : null,
                'description' => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
                'is_active' => (bool) $validated['is_active'],
            ]);

            $this->syncContractorsFromText($project, $validated['contractors_text'] ?? '');
        });

        return redirect()
            ->back()
            ->with('success', "Project \"{$project->code}\" updated successfully.");
    }

    public function toggleStatus(Request $request, Project $project)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $newState = ! $project->is_active;
        $project->update(['is_active' => $newState]);

        $label = $newState ? 'activated' : 'archived';

        return redirect()
            ->back()
            ->with('success', "Project \"{$project->code}\" has been {$label}.");
    }

    public function destroy(Request $request, Project $project)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        if ($project->correspondences()->exists()) {
            return redirect()
                ->back()
                ->withErrors([
                    'project' => "Cannot delete \"{$project->code}\" because it already has correspondence records. Archive it instead so it hides from dropdowns.",
                ]);
        }

        $code = $project->code;
        $project->delete();

        return redirect()
            ->back()
            ->with('success', "Project \"{$code}\" permanently deleted.");
    }

    private function syncContractorsFromText(Project $project, ?string $rawText): void
    {
        $lines = preg_split('/[\r\n,]+/', (string) $rawText) ?: [];
        $names = [];

        foreach ($lines as $line) {
            $clean = trim($line);
            if ($clean !== '') {
                $names[mb_strtoupper($clean)] = mb_substr($clean, 0, 200);
            }
        }

        $project->contractors()->delete();

        foreach ($names as $name) {
            $project->contractors()->create([
                'name' => $name,
                'is_active' => true,
            ]);
        }
    }
}
