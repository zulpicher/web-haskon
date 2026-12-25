<?php

namespace App\Console\Commands;

use App\Models\Correspondence;
use App\Models\Project;
use App\Models\ProjectContractor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportLegacyHaskonCommand extends Command
{
    protected $signature = 'haskon:import-legacy
        {file? : Relative or absolute path to legacy SQL dump (default: storage/app/haskon_legacy.sql)}
        {--fresh : Remove previously imported legacy correspondences before importing}
        {--dry-run : Parse and verify row counts & last numbers without writing to database}';

    protected $description = 'Import and sanitize legacy VB.NET correspondence & master project data from SQL dump';

    /**
     * Map legacy correspondence tables to new category constants.
     *
     * @var array<string, string>
     */
    private const CORRESPONDENCE_TABLES = [
        'table_agreement' => Correspondence::CAT_AGREEMENT,
        'table_contract' => Correspondence::CAT_CONTRACT,
        'table_practical' => Correspondence::CAT_PRACTICAL_COMPLETION,
        'table_final' => Correspondence::CAT_FINAL_COMPLETION,
        'table_general' => Correspondence::CAT_OFFICE_GENERAL,
        'table_finance' => Correspondence::CAT_OFFICE_FINANCE,
        'table_hrd' => Correspondence::CAT_OFFICE_HRD,
        'table_iso' => Correspondence::CAT_OFFICE_ISO,
        'table_prj_letter_out' => Correspondence::CAT_PROJECT_LETTER,
        'table_prj_ltr' => Correspondence::CAT_PROJECT_GENERAL,
        'table_prj_drv' => Correspondence::CAT_PROJECT_DIRECTIVE,
        'table_prj_memo' => Correspondence::CAT_PROJECT_MEMO,
        'table_tender' => Correspondence::CAT_TENDER,
        'table_ss_adm' => Correspondence::CAT_SUBMITTAL_ADM,
        'table_ss_md' => Correspondence::CAT_SUBMITTAL_MS,
        'table_ss_sd' => Correspondence::CAT_SUBMITTAL_SD,
        'table_ss_ss' => Correspondence::CAT_SUBMITTAL_SS,
    ];

    /**
     * @var array<string, array{id: int, code: string, client_name: ?string, is_active: bool}>
     */
    private array $projectMap = [];

    /**
     * @var array<string, bool>
     */
    private array $contractorSet = [];

    /**
     * @var array<string, bool>
     */
    private array $dedupeSet = [];

    /**
     * @var array<int, array<string, mixed>>
     */
    private array $insertBatch = [];

    /**
     * @var array<string, array{
     *     table: string,
     *     imported: int,
     *     duplicates: int,
     *     skipped: int,
     *     max_seq: int,
     *     latest_date: string,
     *     latest_ref: string
     * }>
     */
    private array $stats = [];

    private bool $dryRun = false;

    private string $nowTimestamp = '';

    private int $virtualProjectId = 1;

    private int $masterProjectsCreated = 0;

    private int $archivedProjectsDiscovered = 0;

    private int $contractorsCreated = 0;

    public function handle(): int
    {
        ini_set('memory_limit', '512M');
        DB::disableQueryLog();

        $this->dryRun = (bool) $this->option('dry-run');
        $this->nowTimestamp = now()->format('Y-m-d H:i:s');

        $fileArg = $this->argument('file') ?: 'storage/app/haskon_legacy.sql';
        $filePath = str_starts_with($fileArg, '/') ? $fileArg : base_path($fileArg);

        if (! is_file($filePath) || ! is_readable($filePath)) {
            $this->error("SQL file not found or not readable at: {$filePath}");
            $this->line('Tip: Copy your SQL dump first -> cp ~/intern/"haskon_db(1).sql" ~/intern/haskon/storage/app/haskon_legacy.sql');

            return self::FAILURE;
        }

        if (! $this->dryRun) {
            $existingLegacyCount = Correspondence::where('is_legacy', true)->count();

            if ($existingLegacyCount > 0) {
                if (! $this->option('fresh')) {
                    $this->warn("Found {$existingLegacyCount} existing legacy correspondence records in database.");
                    $this->line('Re-run with --fresh to replace legacy records cleanly: php artisan haskon:import-legacy --fresh');

                    return self::FAILURE;
                }

                $this->info("Cleaning {$existingLegacyCount} previous legacy correspondence records...");
                Correspondence::where('is_legacy', true)->delete();
            }
        }

        foreach (self::CORRESPONDENCE_TABLES as $table => $category) {
            $this->stats[$category] = [
                'table' => $table,
                'imported' => 0,
                'duplicates' => 0,
                'skipped' => 0,
                'max_seq' => 0,
                'latest_date' => '0000-00-00',
                'latest_ref' => '-',
            ];
        }

        $this->preloadExistingProjects();

        $modeLabel = $this->dryRun ? '[DRY-RUN] ' : '';
        $this->info("{$modeLabel}Pass 1/2: Importing master projects & contractors from table_project...");
        $this->streamSqlTables($filePath, ['table_project' => true]);

        $this->info("{$modeLabel}Pass 2/2: Importing & sanitizing 17 correspondence tables...");
        $this->streamSqlTables($filePath, self::CORRESPONDENCE_TABLES);
        $this->flushCorrespondenceBatch();

        $this->renderSummaryReport();

        return self::SUCCESS;
    }

    private function preloadExistingProjects(): void
    {
        if ($this->dryRun) {
            return;
        }

        Project::query()->get(['id', 'code', 'client_name', 'is_active'])->each(function (Project $p) {
            $this->projectMap[mb_strtoupper($p->code)] = [
                'id' => (int) $p->id,
                'code' => $p->code,
                'client_name' => $p->client_name,
                'is_active' => (bool) $p->is_active,
            ];
        });

        ProjectContractor::query()->get(['project_id', 'name'])->each(function (ProjectContractor $c) {
            $key = $c->project_id . '|' . mb_strtoupper($c->name);
            $this->contractorSet[$key] = true;
        });
    }

    /**
     * Stream SQL file statement-by-statement, ignoring unrelated legacy tables.
     *
     * @param  array<string, mixed>  $allowedTables
     */
    private function streamSqlTables(string $filePath, array $allowedTables): void
    {
        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            throw new \RuntimeException("Unable to open {$filePath}");
        }

        $activeTable = null;
        $skippingStatement = false;
        $inQuote = false;
        $buffer = '';

        try {
            while (($rawLine = fgets($handle)) !== false) {
                if ($skippingStatement) {
                    if ($this->statementEndsOutsideQuotes($rawLine, $inQuote)) {
                        $skippingStatement = false;
                        $inQuote = false;
                    }
                    continue;
                }

                if ($activeTable !== null) {
                    $buffer .= $rawLine;
                    if ($this->statementEndsOutsideQuotes($rawLine, $inQuote)) {
                        $this->processInsertStatement($activeTable, $buffer);
                        $activeTable = null;
                        $buffer = '';
                        $inQuote = false;
                    }
                    continue;
                }

                $trimmed = ltrim($rawLine);
                if (! str_starts_with(strtoupper($trimmed), 'INSERT INTO')) {
                    continue;
                }

                if (! preg_match('/^INSERT\s+INTO\s+`([^`]+)`/i', $trimmed, $m)) {
                    continue;
                }

                $tableName = strtolower($m[1]);
                $inQuote = false;

                if (! isset($allowedTables[$tableName])) {
                    if (! $this->statementEndsOutsideQuotes($rawLine, $inQuote)) {
                        $skippingStatement = true;
                    } else {
                        $inQuote = false;
                    }
                    continue;
                }

                $activeTable = $tableName;
                $buffer = $rawLine;

                if ($this->statementEndsOutsideQuotes($rawLine, $inQuote)) {
                    $this->processInsertStatement($activeTable, $buffer);
                    $activeTable = null;
                    $buffer = '';
                    $inQuote = false;
                }
            }
        } finally {
            fclose($handle);
        }
    }

    private function statementEndsOutsideQuotes(string $line, bool &$inQuote): bool
    {
        $len = strlen($line);
        $endedWithSemicolon = false;

        for ($i = 0; $i < $len; $i++) {
            $ch = $line[$i];

            if ($inQuote) {
                if ($ch === '\\' && $i + 1 < $len) {
                    $i++;
                } elseif ($ch === "'") {
                    if ($i + 1 < $len && $line[$i + 1] === "'") {
                        $i++;
                    } else {
                        $inQuote = false;
                    }
                }
                continue;
            }

            if ($ch === "'") {
                $inQuote = true;
                $endedWithSemicolon = false;
            } elseif ($ch === ';') {
                $endedWithSemicolon = true;
            } elseif (! ctype_space($ch)) {
                $endedWithSemicolon = false;
            }
        }

        return ! $inQuote && $endedWithSemicolon;
    }

    private function processInsertStatement(string $table, string $sql): void
    {
        if (! preg_match('/^INSERT\s+INTO\s+`[^`]+`\s*(?:\(([^)]+)\))?\s*VALUES\s*/is', $sql, $m)) {
            return;
        }

        $columns = [];
        if (! empty($m[1]) && preg_match_all('/`([^`]+)`/', $m[1], $colMatches)) {
            $columns = array_map('strtoupper', $colMatches[1]);
        }

        $offset = strlen($m[0]);
        $len = strlen($sql);

        $depth = 0;
        $inQuote = false;
        $wasQuoted = false;
        $currentVal = '';
        $rowValues = [];

        for ($i = $offset; $i < $len; $i++) {
            $ch = $sql[$i];

            if ($inQuote) {
                if ($ch === '\\' && $i + 1 < $len) {
                    $next = $sql[++$i];
                    $currentVal .= match ($next) {
                        'n' => "\n",
                        'r' => "\r",
                        't' => "\t",
                        '0' => '',
                        default => $next,
                    };
                } elseif ($ch === "'") {
                    if ($i + 1 < $len && $sql[$i + 1] === "'") {
                        $currentVal .= "'";
                        $i++;
                    } else {
                        $inQuote = false;
                    }
                } else {
                    $currentVal .= $ch;
                }
                continue;
            }

            if ($depth === 0) {
                if ($ch === '(') {
                    $depth = 1;
                    $rowValues = [];
                    $currentVal = '';
                    $wasQuoted = false;
                } elseif ($ch === ';') {
                    break;
                }
                continue;
            }

            if ($ch === "'") {
                $inQuote = true;
                $wasQuoted = true;
            } elseif ($ch === ',') {
                $rowValues[] = $this->finalizeToken($currentVal, $wasQuoted);
                $currentVal = '';
                $wasQuoted = false;
            } elseif ($ch === ')') {
                $rowValues[] = $this->finalizeToken($currentVal, $wasQuoted);
                $this->dispatchRow($table, $columns, $rowValues);
                $depth = 0;
                $rowValues = [];
                $currentVal = '';
                $wasQuoted = false;
            } elseif (! ctype_space($ch)) {
                $currentVal .= $ch;
            }
        }
    }

    private function finalizeToken(string $raw, bool $wasQuoted): ?string
    {
        if (! $wasQuoted && ($raw === '' || strtoupper($raw) === 'NULL')) {
            return null;
        }

        return $raw;
    }

    /**
     * @param  array<int, string>  $columns
     * @param  array<int, ?string>  $values
     */
    private function dispatchRow(string $table, array $columns, array $values): void
    {
        $assoc = [];
        foreach ($columns as $idx => $colName) {
            $assoc[$colName] = $values[$idx] ?? null;
        }

        if ($table === 'table_project') {
            $this->importMasterProjectRow($assoc);

            return;
        }

        $category = self::CORRESPONDENCE_TABLES[$table] ?? null;
        if ($category !== null) {
            $this->importCorrespondenceRow($table, $category, $assoc);
        }
    }

    /**
     * @param  array<string, ?string>  $row
     */
    private function importMasterProjectRow(array $row): void
    {
        $rawCode = $this->cleanText($row['SUB_PRJ'] ?? null);
        if ($rawCode === '') {
            return;
        }

        $code = mb_substr(Project::normalizeCode($rawCode), 0, 100);
        $client = $this->nullableLimit($this->cleanText($row['CLIENT_NAME'] ?? null), 200);
        $contractor = $this->nullableLimit($this->cleanText($row['CONTRACTOR'] ?? null), 200);

        $project = $this->resolveProject($code, $client, true);

        if ($contractor !== null && $project !== null) {
            $cKey = $project['id'] . '|' . mb_strtoupper($contractor);
            if (! isset($this->contractorSet[$cKey])) {
                if (! $this->dryRun) {
                    ProjectContractor::firstOrCreate(
                        ['project_id' => $project['id'], 'name' => $contractor],
                        ['is_active' => true]
                    );
                }
                $this->contractorSet[$cKey] = true;
                $this->contractorsCreated++;
            }
        }
    }

    /**
     * @return array{id: int, code: string, client_name: ?string, is_active: bool}|null
     */
    private function resolveProject(?string $rawCode, ?string $clientName, bool $shouldBeActive): ?array
    {
        if ($rawCode === null || trim($rawCode) === '') {
            return null;
        }

        $normalized = mb_substr(Project::normalizeCode($rawCode), 0, 100);
        if ($normalized === '') {
            return null;
        }

        $upperKey = mb_strtoupper($normalized);

        if (isset($this->projectMap[$upperKey])) {
            $existing = &$this->projectMap[$upperKey];

            $needsUpdate = false;
            $updates = [];

            if ($shouldBeActive && ! $existing['is_active']) {
                $existing['is_active'] = true;
                $updates['is_active'] = true;
                $needsUpdate = true;
            }

            if (($existing['client_name'] === null || $existing['client_name'] === '') && $clientName !== null && $clientName !== '') {
                $existing['client_name'] = $clientName;
                $updates['client_name'] = $clientName;
                $needsUpdate = true;
            }

            if ($needsUpdate && ! $this->dryRun) {
                Project::where('id', $existing['id'])->update($updates);
            }

            return $existing;
        }

        if ($this->dryRun) {
            $entry = [
                'id' => $this->virtualProjectId++,
                'code' => $normalized,
                'client_name' => $clientName,
                'is_active' => $shouldBeActive,
            ];
            $this->projectMap[$upperKey] = $entry;
            if ($shouldBeActive) {
                $this->masterProjectsCreated++;
            } else {
                $this->archivedProjectsDiscovered++;
            }

            return $entry;
        }

        $model = Project::where('code', $normalized)->first();

        if (! $model) {
            $model = Project::create([
                'code' => $normalized,
                'client_name' => $clientName,
                'is_active' => $shouldBeActive,
            ]);

            if ($shouldBeActive) {
                $this->masterProjectsCreated++;
            } else {
                $this->archivedProjectsDiscovered++;
            }
        } elseif ($shouldBeActive && ! $model->is_active) {
            $model->update(['is_active' => true]);
        }

        $entry = [
            'id' => (int) $model->id,
            'code' => $model->code,
            'client_name' => $model->client_name,
            'is_active' => (bool) $model->is_active,
        ];

        $this->projectMap[$upperKey] = $entry;
        $this->projectMap[mb_strtoupper($model->code)] = $entry;

        return $entry;
    }

    /**
     * @param  array<string, ?string>  $row
     */
    private function importCorrespondenceRow(string $table, string $category, array $row): void
    {
        $seq = (int) ($row['NUM'] ?? $row['NUMBERING'] ?? $row['RESPONSE_NUM'] ?? 0);
        $refNo = $this->cleanText(
            $row['REF_NO']
            ?? $row['FULL_REFERENCE_NO']
            ?? $row['PRJ_REF_NO']
            ?? $row['TEN_REF_NO']
            ?? $row['RESPONSE_FULL']
            ?? null
        );

        // Skip legacy VB.NET unnumbered / empty bug rows (e.g. '/HRD/XII/26' with NUM=0)
        if ($seq <= 0 || $refNo === '' || str_starts_with($refNo, '/')) {
            $this->stats[$category]['skipped']++;

            return;
        }

        $subject = $this->cleanText($row['SUBJECT'] ?? null);
        if ($subject === '') {
            $subject = '-';
        }

        $attention = $this->nullableLimit($this->cleanText($row['ATTENTION'] ?? null), 255);
        $clientName = $this->nullableLimit($this->cleanText($row['CLIENT_NAME'] ?? $row['CLIENT'] ?? null), 200);
        $contractorName = $this->nullableLimit($this->cleanText($row['CONTRACTOR'] ?? $row['CONRACTOR'] ?? null), 200);
        $externalRef = $this->nullableLimit($this->cleanText($row['CON_REF'] ?? null), 180);

        $notesParts = [];
        $rawNotes = $this->cleanText($row['NOTES'] ?? null);
        if ($rawNotes !== '') {
            $notesParts[] = $rawNotes;
        }

        $extraSourceNote = null;
        $deliveryMethod = $this->normalizeDeliveryMethod(
            $row['DOCUMENT_TYPE'] ?? $row['SOURCE'] ?? null,
            $extraSourceNote
        );
        if ($extraSourceNote !== null) {
            $notesParts[] = $extraSourceNote;
        }

        $incomingDate = $this->parseLegacyDate($row['DATE_INCOMING'] ?? null);
        $documentDate = $this->parseLegacyDate($row['DATE_PROCESS'] ?? null);

        if ($documentDate === null) {
            $documentDate = $incomingDate ?? '2011-01-01';
            $notesParts[] = '[Legacy process date missing]';
        }

        $trackStatus = $this->nullableLimit(strtoupper($this->cleanText($row['STATUS'] ?? null)), 30);

        // Determine project code from column or extract from structured reference number
        $rawProjectCode = $this->cleanText($row['SUB_PRJ'] ?? null);
        if ($rawProjectCode === '') {
            $rawProjectCode = $this->extractProjectCodeFromRef($category, $refNo);
        }
        $projectCode = $this->nullableLimit(
            $rawProjectCode !== '' ? Project::normalizeCode($rawProjectCode) : '',
            100
        );

        // Extract creator initials from column or reference prefix
        $initials = $this->cleanInitials($row['LOGIN'] ?? $row['LOGIN_NAME'] ?? $row['LOGIN_ID'] ?? null);
        if ($initials === null) {
            $initials = $this->extractInitialsFromRef($category, $refNo);
        }

        // Deduplicate verbatim duplicate blocks from legacy MyISAM tables
        $dedupeKey = md5(implode('|', [
            $category,
            mb_strtoupper((string) $projectCode),
            $seq,
            mb_strtoupper($refNo),
            $documentDate,
            mb_strtolower($subject),
        ]));

        if (isset($this->dedupeSet[$dedupeKey])) {
            $this->stats[$category]['duplicates']++;

            return;
        }
        $this->dedupeSet[$dedupeKey] = true;

        $projectEntry = null;
        if ($projectCode !== null) {
            $isRecentActivity = $documentDate >= '2024-01-01';
            $projectEntry = $this->resolveProject($projectCode, $clientName, $isRecentActivity);
        }

        $limitedRefNo = mb_substr($refNo, 0, 180);
        $notes = count($notesParts) > 0 ? implode(' | ', $notesParts) : null;

        if (! $this->dryRun) {
            $this->insertBatch[] = [
                'category' => $category,
                'sequence_number' => $seq,
                'reference_no' => $limitedRefNo,
                'project_id' => $projectEntry['id'] ?? null,
                'project_code' => $projectEntry['code'] ?? $projectCode,
                'client_name' => $clientName ?? ($projectEntry['client_name'] ?? null),
                'contractor_name' => $contractorName,
                'document_date' => $documentDate,
                'incoming_date' => $incomingDate,
                'delivery_method' => $deliveryMethod,
                'attention' => $attention,
                'subject' => $subject,
                'track_status' => $trackStatus,
                'external_ref' => $externalRef,
                'notes' => $notes,
                'user_id' => null,
                'creator_initials' => $initials,
                'is_void' => false,
                'void_reason' => null,
                'voided_at' => null,
                'voided_by' => null,
                'is_legacy' => true,
                'legacy_table' => $table,
                'created_at' => $this->nowTimestamp,
                'updated_at' => $this->nowTimestamp,
            ];

            if (count($this->insertBatch) >= 500) {
                $this->flushCorrespondenceBatch();
            }
        }

        $stat = &$this->stats[$category];
        $stat['imported']++;
        if ($seq > $stat['max_seq']) {
            $stat['max_seq'] = $seq;
        }
        if ($documentDate >= $stat['latest_date']) {
            $stat['latest_date'] = $documentDate;
            $stat['latest_ref'] = $limitedRefNo;
        }
    }

    private function flushCorrespondenceBatch(): void
    {
        if ($this->dryRun || empty($this->insertBatch)) {
            $this->insertBatch = [];

            return;
        }

        DB::table('correspondences')->insert($this->insertBatch);
        $this->insertBatch = [];
    }

    private function extractProjectCodeFromRef(string $category, string $refNo): string
    {
        if (in_array($category, [
            Correspondence::CAT_AGREEMENT,
            Correspondence::CAT_CONTRACT,
            Correspondence::CAT_PRACTICAL_COMPLETION,
            Correspondence::CAT_FINAL_COMPLETION,
        ], true)) {
            if (preg_match('/^(?:AG|C|PC|MC|FC)-\s*\d+\/([^\/]+)\//i', $refNo, $m)) {
                return trim($m[1]);
            }
        }

        if ($category === Correspondence::CAT_PROJECT_LETTER) {
            if (preg_match('/^[^\/]+\/([^\/]+)\/\d+$/', $refNo, $m)) {
                return trim($m[1]);
            }
        }

        return '';
    }

    private function extractInitialsFromRef(string $category, string $refNo): ?string
    {
        $patterns = [
            Correspondence::CAT_PROJECT_GENERAL => '/^([A-Z0-9]{1,10})\s*\/\s*PRO\s*\//i',
            Correspondence::CAT_TENDER => '/^([A-Z0-9]{1,10})\s*\/\s*TEN\s*\//i',
            Correspondence::CAT_OFFICE_GENERAL => '/^([A-Z0-9]{1,10})\s*\/\s*GEN\s*\//i',
            Correspondence::CAT_OFFICE_FINANCE => '/^([A-Z0-9]{1,10})\s*\/\s*FIN\s*\//i',
            Correspondence::CAT_OFFICE_ISO => '/^([A-Z0-9]{1,10})\s*\/\s*ISO\s*\//i',
            Correspondence::CAT_PROJECT_LETTER => '/^([A-Z0-9]{1,10})\s*\//i',
        ];

        $pattern = $patterns[$category] ?? null;
        if ($pattern && preg_match($pattern, $refNo, $m)) {
            return $this->cleanInitials($m[1]);
        }

        return null;
    }

    private function cleanInitials(?string $raw): ?string
    {
        $val = $this->cleanText($raw);
        if ($val === '') {
            return null;
        }

        $cleaned = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $val) ?? '');

        return $cleaned !== '' ? mb_substr($cleaned, 0, 20) : null;
    }

    private function normalizeDeliveryMethod(?string $raw, ?string &$extraNote = null): ?string
    {
        $val = $this->cleanText($raw);
        if ($val === '') {
            return null;
        }

        return match (strtoupper($val)) {
            'EMAIL', 'E-MAIL' => 'Email',
            'LETTER', 'SURAT' => 'Letter',
            'FAX', 'FACSIMILE' => 'Fax',
            'MEMO' => 'Memo',
            'NOTES', 'NOTE' => 'Notes',
            'MINUTES', 'MOM' => 'Minutes',
            default => (function () use ($val, &$extraNote) {
                $extraNote = "Legacy source: {$val}";

                return null;
            })(),
        };
    }

    private function parseLegacyDate(?string $raw): ?string
    {
        $val = $this->cleanText($raw);
        if ($val === '' || $val === '0000-00-00') {
            return null;
        }

        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $val, $m)) {
            $y = (int) $m[1];
            $mo = (int) $m[2];
            $d = (int) $m[3];

            if ($y >= 1980 && $y <= 2100 && checkdate($mo, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mo, $d);
            }
        }

        return null;
    }

    private function cleanText(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $str = $value;

        if (! mb_check_encoding($str, 'UTF-8')) {
            $str = mb_convert_encoding($str, 'UTF-8', 'Windows-1252');
        }

        $cleaned = @iconv('UTF-8', 'UTF-8//IGNORE', $str);
        if ($cleaned !== false) {
            $str = $cleaned;
        }

        // Clean common double-encoded NBSP & mojibake from legacy MySQL latin1/utf8
        $str = str_replace(
            ["\xC3\x82\xC2\xA0", "\xC2\xA0", 'Â ', "\r\n", "\r"],
            [' ', ' ', ' ', "\n", "\n"],
            $str
        );

        return trim($str);
    }

    private function nullableLimit(string $value, int $maxLength): ?string
    {
        if ($value === '') {
            return null;
        }

        return mb_substr($value, 0, $maxLength);
    }

    private function renderSummaryReport(): void
    {
        $this->newLine();
        $heading = $this->dryRun
            ? 'LEGACY IMPORT DRY-RUN REPORT (NO DB CHANGES WRITTEN)'
            : 'LEGACY IMPORT COMPLETED SUCCESSFULLY';
        $this->info($heading);

        $this->line(sprintf(
            'Projects: %d active master | %d archived historical | %d project-contractor links',
            $this->masterProjectsCreated,
            $this->archivedProjectsDiscovered,
            $this->contractorsCreated
        ));
        $this->newLine();

        $rows = [];
        $totalImported = 0;
        $totalDupes = 0;
        $totalSkipped = 0;

        foreach ($this->stats as $category => $s) {
            $totalImported += $s['imported'];
            $totalDupes += $s['duplicates'];
            $totalSkipped += $s['skipped'];

            $rows[] = [
                $category,
                $s['table'],
                number_format($s['imported']),
                number_format($s['duplicates']),
                number_format($s['skipped']),
                number_format($s['max_seq']),
                $s['latest_date'] === '0000-00-00' ? '-' : $s['latest_date'],
                mb_strimwidth($s['latest_ref'], 0, 32, '...'),
            ];
        }

        $this->table(
            ['Category', 'Legacy Table', 'Imported', 'Dupes Removed', 'Invalid Skipped', 'Max Seq', 'Latest Date', 'Latest Ref'],
            $rows
        );

        $this->info(sprintf(
            'Totals -> Imported: %s | Duplicates Removed: %s | Broken/Zero Skipped: %s',
            number_format($totalImported),
            number_format($totalDupes),
            number_format($totalSkipped)
        ));
    }
}
