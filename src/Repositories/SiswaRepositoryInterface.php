<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Siswa;

interface SiswaRepositoryInterface
{
    public function cariByNim(string $nim): ?Siswa;

    /**
     * @return array<int, float>
     */
    public function ambilNilaiByNim(string $nim): array;
}
