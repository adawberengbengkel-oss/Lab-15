<?php

declare(strict_types=1);

namespace App\Models;

final class Siswa
{
    public function __construct(
        public readonly string $nim,
        public readonly string $nama,
        public readonly string $kelas
    ) {
    }
}
