<?php

namespace App\Services;

use App\Models\Correspondence;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DocumentNumberService
{
    /**
     * Categories whose sequence resets to 1 for each distinct project code.
     */
    public const PER_PROJECT_CATEGORIES = [
        Correspondence::CAT_PROJECT_LETTER,
        Correspondence::CAT_PROJECT_DIRECTIVE,
        Correspondence::CAT_PROJECT_MEMO,
        Correspondence::CAT_SUBMITTAL_SS,
        Correspondence::CAT_SUBMITTAL_SD,
        Correspondence::CAT_SUBMITTAL_MS,
        Correspondence::CAT_SUBMITTAL_ADM,
    ];

    /**
     * Categories that strictly require selecting an active project.
     */
    public const PROJECT_REQUIRED_CATEGORIES = [
        Correspondence::CAT_PROJECT_LETTER,
        Correspondence::CAT_PROJECT_DIRECTIVE,
        Correspondence::CAT_PROJECT_MEMO,
        Correspondence::CAT_AGREEMENT,
        Correspondence::CAT_CONTRACT,
        Correspondence::CAT_PRACTICAL_COMPLETION,
        Correspondence::CAT_MAINTENANCE_COMPLETION,
        Correspondence::CAT_FINAL_COMPLETION,
        Correspondence::CAT_SUBMITTAL_SS,
        Correspondence::CAT_SUBMITTAL_SD,
        Correspondence::CAT_SUBMITTAL_MS,
        Correspondence::CAT_SUBMITTAL_ADM,
    ];

    /**
     * Issue a new sequential correspondence reference number atomically.
     *
     * @param  array<string, mixed>  $data
     */
    public function generate(User $user, array $data): Correspondence
    {
        $initials = User::normalizeInitials($user->initials);

        if (! $initials) {
            throw ValidationException::withMessages([
                'initials' => 'Your account does not have Staff Initials configured yet. Please contact an Administrator to set your initials in User Management.',
            ]);
        }

        $category = (string) $data['category'];
        $docDate = Carbon::parse($data['document_date'] ?? now()->toDateString());

        $project = null;
        if (! empty($data['project_id'])) {
            $project = Project::find($data['project_id']);
        }

        if (in_array($category, self::PROJECT_REQUIRED_CATEGORIES, true) && ! $project) {
            throw ValidationException::withMessages([
                'project_id' => 'Please select a valid Project for this document category.',
            ]);
        }

        $isPerProject = in_array($category, self::PER_PROJECT_CATEGORIES, true);
        $lockScope = $isPerProject && $project
            ? "{$category}:prj:{$project->id}"
            : "{$category}:global";

        $lock = Cache::lock("corr_seq_lock:{$lockScope}", 10);

        return $lock->block(5, function () use ($user, $initials, $category, $docDate, $project, $isPerProject, $data) {
            return DB::transaction(function () use ($user, $initials, $category, $docDate, $project, $isPerProject, $data) {
                $seqQuery = Correspondence::query()->where('category', $category);

                if ($isPerProject && $project) {
                    $seqQuery->where(function ($q) use ($project) {
                        $q->where('project_id', $project->id)
                            ->orWhere('project_code', $project->code);
                    });
                }

                // Include voided records in MAX calculation so sequence numbers are never reused or duplicated
                $lastSeq = (int) $seqQuery->lockForUpdate()->max('sequence_number');
                $nextSeq = $lastSeq + 1;

                $projectCode = $project?->code;
                $referenceNo = $this->formatReferenceNumber(
                    category: $category,
                    seq: $nextSeq,
                    initials: $initials,
                    projectCode: $projectCode,
                    docDate: $docDate
                );

                $trackStatus = null;
                if ($category === Correspondence::CAT_PROJECT_DIRECTIVE) {
                    $trackStatus = in_array($data['track_status'] ?? '', ['OUTSTANDING', 'COMPLETED'], true)
                        ? $data['track_status']
                        : 'OUTSTANDING';
                } elseif (str_starts_with($category, 'submittal_')) {
                    $trackStatus = in_array($data['track_status'] ?? '', ['A', 'B', 'C'], true)
                        ? $data['track_status']
                        : 'A';
                }

                return Correspondence::create([
                    'category' => $category,
                    'sequence_number' => $nextSeq,
                    'reference_no' => $referenceNo,
                    'project_id' => $project?->id,
                    'project_code' => $projectCode,
                    'client_name' => $project?->client_name,
                    'contractor_name' => filled($data['contractor_name'] ?? null) ? trim((string) $data['contractor_name']) : null,
                    'document_date' => $docDate->toDateString(),
                    'incoming_date' => ! empty($data['incoming_date']) ? Carbon::parse($data['incoming_date'])->toDateString() : null,
                    'delivery_method' => filled($data['delivery_method'] ?? null) ? trim((string) $data['delivery_method']) : null,
                    'attention' => filled($data['attention'] ?? null) ? trim((string) $data['attention']) : null,
                    'subject' => trim((string) $data['subject']),
                    'track_status' => $trackStatus,
                    'external_ref' => filled($data['external_ref'] ?? null) ? trim((string) $data['external_ref']) : null,
                    'notes' => filled($data['notes'] ?? null) ? trim((string) $data['notes']) : null,
                    'user_id' => $user->id,
                    'creator_initials' => $initials,
                    'is_void' => false,
                    'is_legacy' => false,
                ]);
            });
        });
    }

    public function formatReferenceNumber(
        string $category,
        int $seq,
        string $initials,
        ?string $projectCode,
        Carbon $docDate
    ): string {
        $roman = Correspondence::romanMonth((int) $docDate->month);
        $yy = $docDate->format('y');
        $prj = trim((string) $projectCode);

        return match ($category) {
            // Project Group
            Correspondence::CAT_PROJECT_LETTER => "{$initials}/{$prj}/{$seq}",
            Correspondence::CAT_PROJECT_GENERAL => "{$initials}/PRO/{$seq}",
            Correspondence::CAT_PROJECT_DIRECTIVE => "PD/{$prj}/{$seq}/{$initials}",
            Correspondence::CAT_PROJECT_MEMO => "{$prj}/PM/{$seq}/{$initials}",

            // Tender Group
            Correspondence::CAT_TENDER => "{$initials}/TEN/{$seq}",

            // Project Legal (Admin Project) Group
            Correspondence::CAT_AGREEMENT => "AG-{$seq}/{$prj}/{$roman}/{$yy}",
            Correspondence::CAT_CONTRACT => "C-{$seq}/{$prj}/{$roman}/{$yy}",
            Correspondence::CAT_PRACTICAL_COMPLETION => "PC-{$seq}/{$prj}/{$roman}/{$yy}",
            Correspondence::CAT_MAINTENANCE_COMPLETION => "MC-{$seq}/{$prj}/{$roman}/{$yy}",
            Correspondence::CAT_FINAL_COMPLETION => "FC-{$seq}/{$prj}/{$roman}/{$yy}",

            // Office Letter (Admin Letter) Group
            Correspondence::CAT_OFFICE_GENERAL => "{$initials}/GEN/{$seq}",
            Correspondence::CAT_OFFICE_FINANCE => "{$initials}/FIN/{$seq}",
            Correspondence::CAT_OFFICE_HRD => "{$seq}/HRD/{$roman}/{$yy}",
            Correspondence::CAT_OFFICE_ISO => "{$initials}/ISO/{$seq}",

            // Technical Submittals Group
            Correspondence::CAT_SUBMITTAL_SS => "SS / {$prj} / {$seq}",
            Correspondence::CAT_SUBMITTAL_SD => "SD / {$prj} / {$seq}",
            Correspondence::CAT_SUBMITTAL_MS => "MS / {$prj} / {$seq}",
            Correspondence::CAT_SUBMITTAL_ADM => "ADM / {$prj} / {$seq}",

            default => "{$initials}/DOC/{$seq}",
        };
    }
}
