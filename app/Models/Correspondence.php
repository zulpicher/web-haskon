<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Correspondence extends Model
{
    // Project Group
    public const CAT_PROJECT_LETTER = 'project_letter';
    public const CAT_PROJECT_GENERAL = 'project_general';
    public const CAT_PROJECT_DIRECTIVE = 'project_directive';
    public const CAT_PROJECT_MEMO = 'project_memo';

    // Tender Group
    public const CAT_TENDER = 'tender';

    // Project Legal (Admin Project) Group
    public const CAT_AGREEMENT = 'agreement';
    public const CAT_CONTRACT = 'contract';
    public const CAT_PRACTICAL_COMPLETION = 'practical_completion';
    public const CAT_MAINTENANCE_COMPLETION = 'maintenance_completion';
    public const CAT_FINAL_COMPLETION = 'final_completion';

    // Office Letter (Admin Letter) Group
    public const CAT_OFFICE_GENERAL = 'office_general';
    public const CAT_OFFICE_FINANCE = 'office_finance';
    public const CAT_OFFICE_HRD = 'office_hrd';
    public const CAT_OFFICE_ISO = 'office_iso';

    // Legacy Technical Submittals Archive (VB.NET table_ss_*)
    public const CAT_SUBMITTAL_SS = 'submittal_ss';
    public const CAT_SUBMITTAL_SD = 'submittal_sd';
    public const CAT_SUBMITTAL_MS = 'submittal_ms';
    public const CAT_SUBMITTAL_ADM = 'submittal_adm';

    public const ROMAN_MONTHS = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII',
    ];

    protected $fillable = [
        'category',
        'sequence_number',
        'reference_no',
        'project_id',
        'project_code',
        'client_name',
        'contractor_name',
        'document_date',
        'incoming_date',
        'delivery_method',
        'attention',
        'subject',
        'track_status',
        'external_ref',
        'notes',
        'user_id',
        'creator_initials',
        'is_void',
        'void_reason',
        'voided_at',
        'voided_by',
        'is_legacy',
        'legacy_table',
    ];

    protected function casts(): array
    {
        return [
            'sequence_number' => 'integer',
            'document_date' => 'date',
            'incoming_date' => 'date',
            'is_void' => 'boolean',
            'voided_at' => 'datetime',
            'is_legacy' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function voidedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'voided_by');
    }

    public static function categoryLabels(): array
    {
        return [
            self::CAT_PROJECT_LETTER => 'Project Correspondence',
            self::CAT_PROJECT_GENERAL => 'Project General (PRO)',
            self::CAT_PROJECT_DIRECTIVE => 'Project Directive (PD)',
            self::CAT_PROJECT_MEMO => 'Project Memo (PM)',
            self::CAT_TENDER => 'Tender Correspondence (TEN)',
            self::CAT_AGREEMENT => 'Agreement (AG)',
            self::CAT_CONTRACT => 'Contract (C)',
            self::CAT_PRACTICAL_COMPLETION => 'Practical Completion (PC)',
            self::CAT_MAINTENANCE_COMPLETION => 'Maintenance Completion (MC)',
            self::CAT_FINAL_COMPLETION => 'Final Completion (FC)',
            self::CAT_OFFICE_GENERAL => 'Office General (GEN)',
            self::CAT_OFFICE_FINANCE => 'Finance Letter (FIN)',
            self::CAT_OFFICE_HRD => 'HRD Letter (HRD)',
            self::CAT_OFFICE_ISO => 'ISO Audit Letter (ISO)',
            self::CAT_SUBMITTAL_SS => 'Material / Sample Submittal (SS)',
            self::CAT_SUBMITTAL_SD => 'Shop Drawing Submittal (SD)',
            self::CAT_SUBMITTAL_MS => 'Method Statement Submittal (MS)',
            self::CAT_SUBMITTAL_ADM => 'Admin / Test Submittal (ADM)',
        ];
    }

    public function categoryLabel(): string
    {
        return self::categoryLabels()[$this->category] ?? ucwords(str_replace('_', ' ', $this->category));
    }

    public static function romanMonth(int $month): string
    {
        return self::ROMAN_MONTHS[$month] ?? 'I';
    }

    public function canBeManagedBy(User $actor): bool
    {
        if ($actor->isAdmin()) {
            return true;
        }

        return $this->user_id !== null && (int) $this->user_id === (int) $actor->id;
    }

    /**
     * Hilangkan kata "Dear" di awal kolom Attention agar sapaan email tidak menjadi "Dear Dear ...".
     */
    public function cleanedAttentionForGreeting(): string
    {
        $raw = trim((string) $this->attention);

        if ($raw === '') {
            return '';
        }

        $withoutDear = preg_replace('/^dear\s+/i', '', $raw) ?? $raw;

        return trim($withoutDear, " \t\n\r\0\x0B,.;:");
    }

    public function buildEmailDraftBody(?string $senderName = null): string
    {
        $target = $this->cleanedAttentionForGreeting();
        $greetingLine = $target !== '' ? "Dear {$target}," : 'Dear Sir/Madam,';
        $closingName = trim((string) $senderName) !== ''
            ? trim((string) $senderName)
            : ($this->user?->name ?? 'PT. Haskon Citra Perdana');

        return implode("\r\n", [
            $this->reference_no,
            '',
            $greetingLine,
            '',
            '',
            'Best regards,',
            '',
            $closingName,
            'PT. Haskon Citra Perdana',
        ]);
    }

    public function buildReplySnippet(): string
    {
        $target = $this->cleanedAttentionForGreeting();
        $greetingLine = $target !== '' ? "Dear {$target}," : 'Dear Sir/Madam,';

        return "{$this->reference_no}\n\n{$greetingLine}\n\n";
    }

    public function mailtoUrl(?string $senderName = null): string
    {
        $subject = rawurlencode(trim((string) $this->subject));
        $body = rawurlencode($this->buildEmailDraftBody($senderName));

        return "mailto:?subject={$subject}&body={$body}";
    }

    public function outlookWebUrl(?string $senderName = null): string
    {
        $subject = rawurlencode(trim((string) $this->subject));
        $body = rawurlencode($this->buildEmailDraftBody($senderName));

        return "https://outlook.office.com/mail/deeplink/compose?subject={$subject}&body={$body}";
    }

    /**
     * Format saran nama file arsip PDF standar kantor (contoh: E.NTB-PONTOON.311.KD.020926.pdf).
     */
    public function suggestedArchiveFilename(): string
    {
        $method = strtoupper(trim((string) $this->delivery_method));

        $prefix = match (true) {
            $this->category === self::CAT_PROJECT_DIRECTIVE => 'PD',
            $this->category === self::CAT_PROJECT_MEMO => 'PM',
            $method === 'LETTER' => 'L',
            $method === 'FAX' => 'F',
            default => 'E',
        };

        $scopeMap = [
            self::CAT_PROJECT_GENERAL => 'PRO',
            self::CAT_TENDER => 'TEN',
            self::CAT_OFFICE_GENERAL => 'GEN',
            self::CAT_OFFICE_FINANCE => 'FIN',
            self::CAT_OFFICE_HRD => 'HRD',
            self::CAT_OFFICE_ISO => 'ISO',
            self::CAT_AGREEMENT => 'AG',
            self::CAT_CONTRACT => 'C',
            self::CAT_PRACTICAL_COMPLETION => 'PC',
            self::CAT_MAINTENANCE_COMPLETION => 'MC',
            self::CAT_FINAL_COMPLETION => 'FC',
        ];

        $rawScope = filled($this->project_code)
            ? (string) $this->project_code
            : ($scopeMap[$this->category] ?? 'DOC');

        $cleanScope = strtoupper(str_replace(['/', '\\'], '-', trim($rawScope)));
        $initials = strtoupper(trim((string) ($this->creator_initials ?: 'HCP')));
        $datePart = $this->document_date ? $this->document_date->format('dmy') : now()->format('dmy');

        return "{$prefix}.{$cleanScope}.{$this->sequence_number}.{$initials}.{$datePart}.pdf";
    }
}