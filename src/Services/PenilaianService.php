<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

final class PenilaianService
{
    /**
     * @param array<int, float|int> $nilai
     */
    public function hitungNilaiAkhir(array $nilai, string $mode = 'berbobot'): float
    {
        foreach ($nilai as $angka) {
            if ($angka < 0 || $angka > 100) {
                throw new InvalidArgumentException('Nilai harus berada pada rentang 0 sampai 100.');
            }
        }

        if ($mode === 'rata') {
            if ($nilai === []) {
                return 0.0;
            }
            return array_sum(array_map(static fn($v): float => (float) $v, $nilai)) / count($nilai);
        }

        if ($mode === 'berbobot') {
            $tugas = (float) ($nilai[0] ?? 0);
            $uts   = (float) ($nilai[1] ?? 0);
            $uas   = (float) ($nilai[2] ?? 0);

            return ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);
        }

        throw new InvalidArgumentException("Mode penilaian tidak dikenal: {$mode}");
    }
}
