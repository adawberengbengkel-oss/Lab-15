<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Siswa;
use PDO;

final class PdoSiswaRepository implements SiswaRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function cariByNim(string $nim): ?Siswa
    {
        $stmt = $this->pdo->prepare('SELECT nim, nama, kelas FROM siswa WHERE nim = :nim LIMIT 1');
        $stmt->execute(['nim' => $nim]);
        $row = $stmt->fetch();

        if (!is_array($row)) {
            return null;
        }

        return new Siswa(
            nim: (string) $row['nim'],
            nama: (string) $row['nama'],
            kelas: (string) $row['kelas']
        );
    }

    public function ambilNilaiByNim(string $nim): array
    {
        $stmt = $this->pdo->prepare('SELECT tugas, uts, uas FROM nilai_siswa WHERE nim = :nim LIMIT 1');
        $stmt->execute(['nim' => $nim]);
        $row = $stmt->fetch();

        if (!is_array($row)) {
            return [0.0, 0.0, 0.0];
        }

        return [
            (float) ($row['tugas'] ?? 0),
            (float) ($row['uts'] ?? 0),
            (float) ($row['uas'] ?? 0),
        ];
    }
}
