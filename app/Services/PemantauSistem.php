<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDO;
use Throwable;

/**
 * Memantau kesehatan aplikasi (database, penyimpanan, disk, memori, error log).
 * Dipakai oleh halaman Admin > Status Sistem dan banner peringatan di layout admin.
 */
class PemantauSistem
{
    /**
     * Jalankan semua pemeriksaan. Setiap hasil berisi: nama, status (ok|peringatan|gagal), detail.
     */
    public function periksa(): array
    {
        return [
            $this->cekDatabase(),
            $this->cekPenyimpanan(),
            $this->cekStorageLink(),
            $this->cekDisk(),
            $this->cekMemori(),
            $this->cekBatasUpload(),
            $this->cekModeDebug(),
            $this->cekError24Jam(),
        ];
    }

    /** Ringkasan masalah untuk banner di layout admin (hanya pemeriksaan ringan). */
    public function ringkasMasalah(): array
    {
        $masalah = [];
        foreach ([$this->cekPenyimpanan(), $this->cekStorageLink(), $this->cekError24Jam()] as $cek) {
            if ($cek['status'] !== 'ok') {
                $masalah[] = $cek['nama'].': '.$cek['detail'];
            }
        }

        return $masalah;
    }

    /** Ambil error terbaru dari storage/logs/alert-*.log */
    public function errorTerbaru(int $batas = 10): array
    {
        $entri = [];
        $files = collect(File::glob(storage_path('logs/alert*.log')))->sort()->reverse()->take(3);

        foreach ($files as $file) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $baris) {
                if (preg_match('/^\[(\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2})[^\]]*\] \w+\.(\w+): (.*)$/', $baris, $m)) {
                    $entri[] = [
                        'waktu' => Carbon::parse($m[1]),
                        'level' => $m[2],
                        'pesan' => mb_strimwidth($m[3], 0, 220, '...'),
                    ];
                }
            }
        }

        return collect($entri)->sortByDesc('waktu')->take($batas)->values()->all();
    }

    // ---------------- Pemeriksaan ----------------

    private function cekDatabase(): array
    {
        try {
            $mulai = microtime(true);
            DB::select('select 1');
            $ms = round((microtime(true) - $mulai) * 1000, 1);
            $versi = DB::connection()->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION);

            return $this->hasil('Koneksi database', $ms > 500 ? 'peringatan' : 'ok',
                DB::connection()->getDriverName()." {$versi}, waktu respon {$ms} ms");
        } catch (Throwable $e) {
            return $this->hasil('Koneksi database', 'gagal', 'Tidak dapat terhubung: '.$e->getMessage());
        }
    }

    private function cekPenyimpanan(): array
    {
        $folder = [storage_path('app/public'), storage_path('app/private'), storage_path('logs')];
        $gagal = array_filter($folder, fn ($f) => ! is_dir($f) || ! is_writable($f));

        return $gagal
            ? $this->hasil('Folder penyimpanan', 'gagal', 'Tidak bisa ditulis: '.implode(', ', array_map('basename', $gagal)))
            : $this->hasil('Folder penyimpanan', 'ok', 'Folder upload dan log dapat ditulis');
    }

    private function cekStorageLink(): array
    {
        return file_exists(public_path('storage'))
            ? $this->hasil('Storage link', 'ok', 'public/storage terhubung, poster dan gambar dapat ditampilkan')
            : $this->hasil('Storage link', 'gagal', 'public/storage belum ada. Jalankan: php artisan storage:link');
    }

    private function cekDisk(): array
    {
        $total = @disk_total_space(base_path());
        $bebas = @disk_free_space(base_path());
        if (! $total) {
            return $this->hasil('Ruang disk', 'peringatan', 'Tidak dapat membaca ruang disk');
        }
        $persen = round($bebas / $total * 100);

        return $this->hasil('Ruang disk', $persen < 10 ? 'peringatan' : 'ok',
            $this->ukuran($bebas).' bebas dari '.$this->ukuran($total)." ({$persen}%)");
    }

    private function cekMemori(): array
    {
        return $this->hasil('Memori PHP', 'ok',
            'Terpakai '.$this->ukuran(memory_get_peak_usage(true)).', batas '.(ini_get('memory_limit') === '-1' ? 'tanpa batas' : ini_get('memory_limit')));
    }

    private function cekBatasUpload(): array
    {
        $upload = $this->keByte(ini_get('upload_max_filesize'));
        $post = $this->keByte(ini_get('post_max_size'));
        $kurang = $upload < 2 * 1024 * 1024 || $post < 2 * 1024 * 1024;

        return $this->hasil('Batas upload file', $kurang ? 'peringatan' : 'ok',
            'upload_max_filesize '.ini_get('upload_max_filesize').', post_max_size '.ini_get('post_max_size').
            ($kurang ? ' (minimal 2M agar upload gambar berjalan)' : ''));
    }

    private function cekModeDebug(): array
    {
        return config('app.debug')
            ? $this->hasil('Mode debug', 'peringatan', 'APP_DEBUG aktif. Matikan (false) saat aplikasi dipakai publik.')
            : $this->hasil('Mode debug', 'ok', 'APP_DEBUG nonaktif');
    }

    private function cekError24Jam(): array
    {
        $jumlah = collect($this->errorTerbaru(200))
            ->filter(fn ($e) => $e['waktu']->gt(now()->subDay()) && in_array($e['level'], ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY']))
            ->count();

        return $jumlah > 0
            ? $this->hasil('Error 24 jam terakhir', 'peringatan', "{$jumlah} error tercatat di storage/logs/alert.log")
            : $this->hasil('Error 24 jam terakhir', 'ok', 'Tidak ada error tercatat');
    }

    // ---------------- Helper ----------------

    private function hasil(string $nama, string $status, string $detail): array
    {
        return compact('nama', 'status', 'detail');
    }

    private function ukuran(float $byte): string
    {
        $satuan = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($byte >= 1024 && $i < count($satuan) - 1) {
            $byte /= 1024;
            $i++;
        }

        return round($byte, 1).' '.$satuan[$i];
    }

    private function keByte(string $nilai): int
    {
        $angka = (int) $nilai;

        return match (strtoupper(substr(trim($nilai), -1))) {
            'G' => $angka * 1024 ** 3,
            'M' => $angka * 1024 ** 2,
            'K' => $angka * 1024,
            default => $angka,
        };
    }
}
