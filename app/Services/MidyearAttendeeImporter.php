<?php

namespace App\Services;

use App\Support\PsaId;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MidyearAttendeeImporter
{
    /**
     * @return array{registration: int, vips: int, total: int}
     */
    public function import(string $registrationPath, string $vipsPath): array
    {
        $registration = $this->readCsv($registrationPath);
        $vips = $this->readCsv($vipsPath);

        $counts = DB::transaction(function () use ($registration, $vips): array {
            $registrationCount = 0;
            foreach ($registration as $row) {
                $this->saveRegistration($row);
                $registrationCount++;
            }

            $vipCount = 0;
            foreach ($vips as $row) {
                $this->saveVip($row);
                $vipCount++;
            }

            return [
                'registration' => $registrationCount,
                'vips' => $vipCount,
                'total' => $registrationCount + $vipCount,
            ];
        });

        return $counts;
    }

    /**
     * @return list<array<string, string>>
     */
    private function readCsv(string $path): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException('Unable to open the CSV file.');
        }

        $file = fopen($path, 'r');
        if ($file === false) {
            throw new RuntimeException('Unable to open the CSV file.');
        }

        try {
            $header = fgetcsv($file, escape: '');
            if ($header === false) {
                throw new RuntimeException('CSV is empty.');
            }

            $columns = array_flip(array_map(
                fn ($value): string => trim(preg_replace('/[^a-z0-9]+/', '_', strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $value)))), '_'),
                $header,
            ));
            $rows = [];

            while (($values = fgetcsv($file, escape: '')) !== false) {
                $row = [];
                foreach ($columns as $name => $index) {
                    $row[$name] = trim((string) ($values[$index] ?? ''));
                }
                $rows[] = $row;
            }

            return $rows;
        } finally {
            fclose($file);
        }
    }

    /** @param array<string, string> $row */
    private function saveRegistration(array $row): void
    {
        $names = $this->splitName($row['full_name'] ?? '');
        $this->save([
            'psa_id' => PsaId::normalize($row['psa_id'] ?? ''),
            'first_name' => $names['first_name'],
            'middle_name' => $names['middle_name'],
            'last_name' => $names['last_name'],
            'payment_ref_no' => $row['ref_no'] ?? '',
        ]);
    }

    /** @param array<string, string> $row */
    private function saveVip(array $row): void
    {
        $this->save([
            'psa_id' => PsaId::normalize($row['psa_id'] ?? ''),
            'first_name' => $row['first_name'] ?? '',
            'middle_name' => $row['middle_name'] ?? '',
            'last_name' => $row['last_name'] ?? '',
            'payment_ref_no' => $row['ref_no'] ?? '',
        ]);
    }

    /** @param array{psa_id: string, first_name: string, middle_name: string, last_name: string, payment_ref_no: string} $data */
    private function save(array $data): void
    {
        if ($data['psa_id'] === '') {
            return;
        }

        DB::table('convention_attendees')->upsert([
            [
                'convention_key' => config('midyear.key'),
                'psa_id' => $data['psa_id'],
                'record_type' => 'member',
                'first_name' => $data['first_name'] ?: null,
                'middle_name' => $data['middle_name'] ?: null,
                'last_name' => $data['last_name'] ?: null,
                'payment_ref_no' => $data['payment_ref_no'] ?: null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['convention_key', 'psa_id'], ['first_name', 'middle_name', 'last_name', 'payment_ref_no', 'updated_at']);
    }

    /** @return array{first_name: string, middle_name: string, last_name: string} */
    private function splitName(string $fullName): array
    {
        $name = trim((string) preg_replace('/,?\s*MD\.?$/i', '', $fullName));
        $parts = preg_split('/\s+/', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $lastName = array_pop($parts) ?? '';
        $firstName = array_shift($parts) ?? '';

        return [
            'first_name' => $firstName,
            'middle_name' => implode(' ', $parts),
            'last_name' => $lastName,
        ];
    }
}
