<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\SiswaRepositoryInterface;
use App\Services\PenilaianService;
use InvalidArgumentException;

final class RaporController extends Controller
{
    public function __construct(
        private readonly SiswaRepositoryInterface $repository,
        private readonly PenilaianService $service
    ) {
    }

    public function show(string $nim, string $mode = 'berbobot'): void
    {
        $siswa = $this->repository->cariByNim($nim);
        if ($siswa === null) {
            $this->json(['error' => 'Data siswa tidak ditemukan'], 404);
            return;
        }

        try {
            $nilai = $this->repository->ambilNilaiByNim($nim);
            $nilaiAkhir = $this->service->hitungNilaiAkhir($nilai, $mode);

            $this->json([
                'nim' => $siswa->nim,
                'nama' => $siswa->nama,
                'kelas' => $siswa->kelas,
                'mode' => $mode,
                'nilai_akhir' => round($nilaiAkhir, 2),
            ]);
        } catch (InvalidArgumentException $e) {
            $this->json(['error' => $e->getMessage()], 422);
        }
    }
}
