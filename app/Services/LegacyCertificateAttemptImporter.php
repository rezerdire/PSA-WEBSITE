<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class LegacyCertificateAttemptImporter
{
    /**
     * @return array{added: int, unchanged: int, skipped: int}
     */
    public function import(string $path): array
    {
        if (! is_file($path) || ! is_readable($path) || ($file = fopen($path, 'r')) === false) {
            throw new RuntimeException('Unable to open the CSV file.');
        }

        try {
            $headers = fgetcsv($file, escape: '');
            if ($headers === false) {
                throw new RuntimeException('CSV is empty.');
            }

            $columns = array_flip(array_map(
                fn ($value): string => trim(preg_replace('/[^a-z0-9]+/', '_', strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value)))), '_'),
                $headers,
            ));

            foreach (['id', 'psa_id', 'psa_id_normalized', 'attendee_name', 'action', 'status', 'failure_stage', 'created_at', 'updated_at'] as $column) {
                if (! isset($columns[$column])) {
                    throw new RuntimeException('Missing required column: '.$column);
                }
            }

            return DB::transaction(function () use ($file, $columns): array {
                $added = 0;
                $unchanged = 0;
                $skipped = 0;
                $seen = [];

                while (($row = fgetcsv($file, escape: '')) !== false) {
                    $value = fn (string $key): string => trim((string) ($row[$columns[$key]] ?? ''));
                    $id = $value('id');
                    $psaId = $value('psa_id');
                    $normalizedPsaId = $value('psa_id_normalized');

                    if ($id === '' && $psaId === '' && $normalizedPsaId === '') {
                        $skipped++;

                        continue;
                    }

                    if ($id === '' || $psaId === '' || $normalizedPsaId === '') {
                        $skipped++;

                        continue;
                    }

                    if (! ctype_digit($id) || isset($seen[$id])) {
                        throw new RuntimeException('Each attempt must have a unique numeric legacy ID.');
                    }

                    $seen[$id] = true;
                    $nullable = fn (string $key): ?string => in_array(strtoupper($value($key)), ['', 'NULL'], true) ? null : $value($key);
                    $data = [
                        'psa_id' => $psaId,
                        'psa_id_normalized' => $normalizedPsaId,
                        'attendee_name' => $nullable('attendee_name'),
                        'action' => $value('action'),
                        'status' => $value('status'),
                        'failure_stage' => $nullable('failure_stage'),
                        'source_created_at' => $value('created_at'),
                        'source_updated_at' => $value('updated_at'),
                    ];

                    foreach (['source_created_at', 'source_updated_at'] as $field) {
                        if (! preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D', $data[$field])) {
                            throw new RuntimeException('An attempt has an invalid timestamp.');
                        }
                    }

                    if ($data['action'] === '' || $data['status'] === '') {
                        throw new RuntimeException('An attempt is missing required details.');
                    }

                    $existing = DB::table('legacy_certificate_attempts')->where('legacy_id', $id)->first();
                    if ($existing) {
                        foreach ($data as $field => $expected) {
                            if ($expected !== $existing->$field) {
                                throw new RuntimeException('A legacy attempt ID conflicts with an existing record.');
                            }
                        }

                        $unchanged++;
                    } else {
                        DB::table('legacy_certificate_attempts')->insert(['legacy_id' => $id, ...$data]);
                        $added++;
                    }
                }

                return ['added' => $added, 'unchanged' => $unchanged, 'skipped' => $skipped];
            });
        } finally {
            fclose($file);
        }
    }
}
