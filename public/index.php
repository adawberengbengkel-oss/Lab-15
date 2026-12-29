<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/autoload.php';

use App\Controllers\RaporController;
use App\Models\Siswa;
use App\Repositories\SiswaRepositoryInterface;
use App\Services\PenilaianService;
use Config\Database;

$nim = (string) ($_GET['nim'] ?? '24.24.032999');
$mode = (string) ($_GET['mode'] ?? 'berbobot');

try {
    $pdo = Database::connect();
    $repository = new \App\Repositories\PdoSiswaRepository($pdo);
} catch (Throwable) {
    // Fallback demo lokal bila MySQL belum dinyalakan saat presentasi
    $repository = new class implements SiswaRepositoryInterface {
        public function cariByNim(string $nim): ?Siswa
        {
            return new Siswa($nim, 'Rabiatul Adawiyah', 'PTI-B/Online');
        }

        public function ambilNilaiByNim(string $nim): array
        {
            return [80.0, 70.0, 90.0];
        }
    };
}

$controller = new RaporController($repository, new PenilaianService());
$controller->show($nim, $mode);
