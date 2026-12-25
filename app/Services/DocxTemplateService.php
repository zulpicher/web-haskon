<?php

namespace App\Services;

use App\Models\Correspondence;
use App\Models\LetterTemplate;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class DocxTemplateService
{
    /**
     * Generate a temporary .docx file populated with correspondence metadata.
     */
    public function generateFilledDocx(LetterTemplate $template, Correspondence $correspondence, User $actor): ?string
    {
        if (! Storage::disk('local')->exists($template->file_path)) {
            return null;
        }

        $sourcePath = Storage::disk('local')->path($template->file_path);
        $ext = strtolower(pathinfo($template->file_name, PATHINFO_EXTENSION));

        if ($ext !== 'docx' || ! class_exists(ZipArchive::class)) {
            return null;
        }

        $tempDir = storage_path('app/temp-docx');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $tempFile = $tempDir . '/draft_' . $correspondence->id . '_' . uniqid() . '.docx';
        if (! copy($sourcePath, $tempFile)) {
            return null;
        }

        $replacements = [
            'REF_NO' => (string) $correspondence->reference_no,
            'DATE' => $correspondence->document_date ? $correspondence->document_date->format('d F Y') : now()->format('d F Y'),
            'PROJECT_CODE' => (string) ($correspondence->project_code ?? '-'),
            'CLIENT_NAME' => (string) ($correspondence->client_name ?? '-'),
            'CONTRACTOR' => (string) ($correspondence->contractor_name ?? '-'),
            'ATTENTION' => (string) ($correspondence->cleanedAttentionForGreeting() ?: ($correspondence->attention ?? '-')),
            'SUBJECT' => (string) $correspondence->subject,
            'INITIALS' => (string) ($correspondence->creator_initials ?? $actor->initials ?? ''),
            'SENDER_NAME' => (string) ($correspondence->user?->name ?? $actor->name),
        ];

        $zip = new ZipArchive();
        if ($zip->open($tempFile) === true) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entryName = $zip->getNameIndex($i);
                if (! is_string($entryName)) {
                    continue;
                }

                if (preg_match('/^word\/(document|header\d*|footer\d*)\.xml$/i', $entryName)) {
                    $xml = $zip->getFromIndex($i);
                    if (is_string($xml) && $xml !== '') {
                        $updatedXml = $this->replaceXmlPlaceholders($xml, $replacements);
                        $zip->addFromString($entryName, $updatedXml);
                    }
                }
            }
            $zip->close();
        }

        return $tempFile;
    }

    /**
     * Replace ${KEY} or {{KEY}} placeholders safely inside Word XML, even when fractured across runs.
     *
     * @param  array<string, string>  $replacements
     */
    private function replaceXmlPlaceholders(string $xml, array $replacements): string
    {
        $escapedMap = [];
        foreach ($replacements as $key => $val) {
            $cleanVal = htmlspecialchars($val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $escapedMap[$key] = $cleanVal;
            $xml = str_replace(['${' . $key . '}', '{{' . $key . '}}'], $cleanVal, $xml);
        }

        // Handle placeholders split by Word XML tags, e.g. <w:t>${</w:t></w:r><w:r><w:t>REF_NO}</w:t>
        $xml = preg_replace_callback(
            '/\$\{(?:<[^>]+>)*([A-Z0-9_]+)(?:<[^>]+>)*\}/',
            function (array $matches) use ($escapedMap) {
                $key = $matches[1];

                return $escapedMap[$key] ?? $matches[0];
            },
            $xml
        ) ?? $xml;

        return $xml;
    }
}
