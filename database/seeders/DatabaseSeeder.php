<?php

namespace Database\Seeders;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Property;
use App\Models\RentReport;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk Teduh Properti (klien fiktif). Aman dijalankan ulang.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->account('admin@teduh.test', 'Admin Demo', UserRole::Admin);
        $this->account('manajer@teduh.test', 'Manajer Demo', UserRole::Manager);
        $owner = $this->account('pemilik@teduh.test', 'Pemilik Demo', UserRole::Owner);

        $griya = $this->property('Griya Bintaro', 'Tangerang Selatan', 20, $owner);
        $kos = $this->property('Kos Margonda', 'Depok', 36);
        $apartemen = $this->property('Apartemen BSD', 'Tangerang Selatan', 16);

        // Kolom: properti, berapa bulan lalu, unit terisi, sewa diterima, tunggakan, status, catatan.
        // Apartemen BSD sengaja belum punya laporan bulan ini, supaya alur tambah laporan bisa dicoba.
        $reports = [
            [$griya, 2, 17, 66_000_000, 2_000_000, ReportStatus::Final, null],
            [$griya, 1, 18, 70_000_000, 2_000_000, ReportStatus::Final, null],
            [$griya, 0, 18, 68_000_000, 4_000_000, ReportStatus::Final, 'Satu unit membayar sebagian, sisanya masuk tunggakan.'],
            [$kos, 2, 33, 51_200_000, 1_600_000, ReportStatus::Final, null],
            [$kos, 1, 32, 48_000_000, 3_200_000, ReportStatus::Final, 'Dua kamar belum membayar.'],
            [$kos, 0, 31, 44_800_000, 4_800_000, ReportStatus::Draft, 'Menunggu konfirmasi penjaga untuk tiga kamar.'],
            [$apartemen, 2, 13, 58_500_000, 0, ReportStatus::Final, null],
            [$apartemen, 1, 14, 58_500_000, 4_500_000, ReportStatus::Final, null],
        ];

        foreach ($reports as [$property, $monthsAgo, $occupied, $collected, $outstanding, $status, $notes]) {
            RentReport::firstOrCreate([
                'property_id' => $property->id,
                'period_month' => now()->startOfMonth()->subMonths($monthsAgo)->format('Y-m'),
            ], [
                'user_id' => $admin->id,
                'occupied_units' => $occupied,
                'rent_collected' => $collected,
                'rent_outstanding' => $outstanding,
                'status' => $status,
                'notes' => $notes,
            ]);
        }
    }

    private function account(string $email, string $name, UserRole $role): User
    {
        return User::updateOrCreate(['email' => $email], [
            'name' => $name,
            'password' => config('demo.password'),
            'role' => $role,
        ]);
    }

    private function property(string $name, string $city, int $units, ?User $owner = null): Property
    {
        return Property::updateOrCreate(['name' => $name], [
            'city' => $city,
            'total_units' => $units,
            'owner_id' => $owner?->id,
        ]);
    }
}
