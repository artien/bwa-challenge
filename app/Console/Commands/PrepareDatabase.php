<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Dijalankan saat container menyala. Data contoh hanya diisi satu kali, waktu database masih kosong,
 * jadi laporan yang dihapus pengguna tidak muncul lagi.
 */
#[Signature('app:prepare-database')]
#[Description('Jalankan migration, lalu isi data demo kalau database masih kosong')]
class PrepareDatabase extends Command
{
    private const LOCK_ID = 20261222;

    public function handle(): int
    {
        $usesPostgres = DB::connection()->getDriverName() === 'pgsql';

        // Beberapa container bisa menyala bersamaan. Kunci ini membuat mereka bergantian.
        if ($usesPostgres) {
            DB::select('select pg_advisory_lock(?)', [self::LOCK_ID]);
        }

        try {
            $this->call('migrate', ['--force' => true]);

            if (User::query()->doesntExist()) {
                $this->call('db:seed', ['--force' => true]);
            }
        } finally {
            if ($usesPostgres) {
                DB::select('select pg_advisory_unlock(?)', [self::LOCK_ID]);
            }
        }

        return self::SUCCESS;
    }
}
