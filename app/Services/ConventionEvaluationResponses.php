<?php

namespace App\Services;

use App\Support\PsaId;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ConventionEvaluationResponses
{
    public function hasResponse(string $psaId, string $configKey = 'convention'): bool
    {
        $url = config($configKey.'.evaluation_responses_csv_url');
        if (! $url) {
            throw new RuntimeException('Evaluation responses are not configured.');
        }

        $response = Http::accept('text/csv')->connectTimeout(3)->timeout(10)->get($url);
        if (! $response->successful()) {
            throw new RuntimeException('Evaluation responses are unavailable.');
        }

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $response->body());
        rewind($stream);
        $psaId = PsaId::normalize($psaId);
        try {
            $headers = fgetcsv($stream, escape: '');
            if ($headers === false) {
                throw new RuntimeException('Evaluation response sheet is empty.');
            }
            $column = null;
            foreach ($headers as $index => $header) {
                $normalized = preg_replace('/[^a-z0-9]/', '', mb_strtolower((string) $header));
                if (
                    str_starts_with($normalized, 'psaid')
                    || in_array($normalized, ['psamemberid', 'psamemberidnumber'], true)
                ) {
                    $column = $index;
                    break;
                }
            }
            if ($column === null) {
                throw new RuntimeException('Evaluation response sheet has no PSA ID column.');
            }
            while (($row = fgetcsv($stream, escape: '')) !== false) {
                if (isset($row[$column]) && PsaId::normalize($row[$column]) === $psaId) {
                    return true;
                }
            }

            return false;
        } finally {
            fclose($stream);
        }
    }
}
