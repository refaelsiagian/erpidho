<?php

namespace Tests\Feature;

use App\Enums\StatusBayarGaji;
use App\Enums\StatusKaryawan;
use App\Enums\StatusPenerimaan;
use App\Enums\StatusProyek;
use App\Models\KaryawanTukang;
use App\Models\Material;
use App\Models\Pengadaan;
use App\Models\PenggajianTukang;
use App\Models\PesananBorongan;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenggajianAndLaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_assign_tukang_for_selesai_borongan_with_catatan_and_download_slip(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $borongan = PesananBorongan::factory()->create(['status_proyek' => StatusProyek::Selesai]);
        $tukangA = KaryawanTukang::factory()->create();
        $tukangB = KaryawanTukang::factory()->create();

        $tanggalDiproses = now()->subDays(2)->toDateString();
        $tanggalDibayar = now()->subDay()->toDateString();

        $response = $this->actingAs($superadmin)->post(route('penggajian.store'), [
            'pesanan_borongan_id' => $borongan->id,
            'tanggal_diproses' => $tanggalDiproses,
            'assignments' => [
                [
                    'karyawan_tukang_id' => $tukangA->id,
                    'total_gaji' => 900000,
                    'status_bayar' => StatusBayarGaji::Dibayar->value,
                    'tanggal_dibayar' => $tanggalDibayar,
                    'catatan' => 'Kepala tukang + bonus target',
                ],
                [
                    'karyawan_tukang_id' => $tukangB->id,
                    'total_gaji' => 650000,
                    'status_bayar' => StatusBayarGaji::BelumDibayar->value,
                    'catatan' => null,
                ],
            ],
        ]);

        $response->assertRedirect(route('penggajian.index'));
        $this->assertDatabaseCount('penggajian_tukangs', 2);

        $gajiA = PenggajianTukang::where('karyawan_tukang_id', $tukangA->id)->firstOrFail();
        $gajiB = PenggajianTukang::where('karyawan_tukang_id', $tukangB->id)->firstOrFail();

        $this->assertSame('Kepala tukang + bonus target', $gajiA->catatan);
        $this->assertSame($tanggalDibayar, $gajiA->tanggal_dibayar?->toDateString());
        $this->assertNull($gajiB->tanggal_dibayar);

        $pdfResponse = $this->actingAs($superadmin)->get(route('penggajian.pdf', $gajiA));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_marking_payroll_paid_sets_tanggal_dibayar_and_locks_status(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $gaji = PenggajianTukang::factory()->create([
            'tanggal_diproses' => now()->subDays(3)->toDateString(),
            'status_bayar' => StatusBayarGaji::BelumDibayar,
            'tanggal_dibayar' => null,
        ]);

        // Rejects tanggal_dibayar earlier than tanggal_diproses
        $this->actingAs($superadmin)
            ->patch(route('penggajian.status', $gaji), [
                'status_bayar' => StatusBayarGaji::Dibayar->value,
                'tanggal_dibayar' => now()->subDays(4)->toDateString(),
            ])
            ->assertSessionHasErrors('tanggal_dibayar');

        // Can edit nominal & catatan while Belum Dibayar
        $this->actingAs($superadmin)
            ->patch(route('penggajian.update', $gaji), [
                'total_gaji' => 775000,
                'catatan' => 'Koreksi lembur',
            ])
            ->assertRedirect();
        $this->assertSame(775000, $gaji->fresh()->total_gaji);
        $this->assertSame('Koreksi lembur', $gaji->fresh()->catatan);

        // Marking Belum Dibayar -> Dibayar succeeds (past date allowed if owner forgot to record earlier)
        $yesterday = now()->subDay()->toDateString();
        $this->actingAs($superadmin)
            ->patch(route('penggajian.status', $gaji), [
                'status_bayar' => StatusBayarGaji::Dibayar->value,
                'tanggal_dibayar' => $yesterday,
            ])
            ->assertRedirect();

        $gaji->refresh();
        $this->assertSame(StatusBayarGaji::Dibayar, $gaji->status_bayar);
        $this->assertSame($yesterday, $gaji->tanggal_dibayar?->toDateString());

        // Attempting to revert Dibayar -> Belum Dibayar or edit nominal is blocked
        $this->actingAs($superadmin)
            ->patch(route('penggajian.status', $gaji), [
                'status_bayar' => StatusBayarGaji::BelumDibayar->value,
            ])
            ->assertSessionHasErrors('status_bayar');

        $this->actingAs($superadmin)
            ->patch(route('penggajian.update', $gaji), [
                'total_gaji' => 100000,
            ])
            ->assertSessionHasErrors('total_gaji');

        $this->assertSame(StatusBayarGaji::Dibayar, $gaji->fresh()->status_bayar);
        $this->assertSame(775000, $gaji->fresh()->total_gaji);
    }

    public function test_report_only_counts_paid_payroll_within_tanggal_dibayar_range(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        Material::factory()->stokKritis()->create(['nama_barang' => 'Gipsum Kritis Test']);

        // Paid sales & borongan inside period (counted in Pemasukan Lunas)
        TransaksiPenjualan::factory()->create([
            'tanggal' => '2026-11-29 10:00:00',
            'tanggal_lunas' => '2026-12-02',
            'total_bayar' => 450000,
        ]);
        $boronganPaid = PesananBorongan::factory()->lunas('2026-12-04')->create([
            'tanggal_mulai' => '2026-11-25',
            'total_biaya' => 2100000,
        ]);

        // Unpaid sales & borongan (counted in Piutang Belum Lunas, NOT Pemasukan Lunas)
        TransaksiPenjualan::factory()->belumLunas()->create([
            'tanggal' => '2026-12-03 10:00:00',
            'total_bayar' => 300000,
        ]);
        PesananBorongan::factory()->create([
            'tanggal_mulai' => '2026-12-03',
            'total_biaya' => 1200000,
        ]);

        // Paid outside period (excluded from period Pemasukan Lunas)
        PesananBorongan::factory()->lunas('2026-12-20')->create([
            'tanggal_mulai' => '2026-12-03',
            'total_biaya' => 999000,
        ]);

        // Paid inside period (should be included)
        PenggajianTukang::factory()->dibayar('2026-12-05')->for($boronganPaid)->create([
            'tanggal_diproses' => '2026-11-28',
            'total_gaji' => 700000,
        ]);

        // Unpaid inside period (should NOT be counted in paid expense)
        PenggajianTukang::factory()->for($boronganPaid)->create([
            'tanggal_diproses' => '2026-12-05',
            'status_bayar' => StatusBayarGaji::BelumDibayar,
            'tanggal_dibayar' => null,
            'total_gaji' => 500000,
        ]);

        // Paid outside period (should NOT be included)
        PenggajianTukang::factory()->dibayar('2026-12-20')->for($boronganPaid)->create([
            'tanggal_diproses' => '2026-12-05',
            'total_gaji' => 900000,
        ]);

        // Ordered in Nov, received in Dec period (MUST be included in Pengadaan Diterima)
        Pengadaan::factory()->create([
            'tanggal_pesan' => '2026-11-28',
            'tanggal_terima' => '2026-12-04',
            'status_penerimaan' => StatusPenerimaan::Diterima,
            'total_pengadaan' => 1350000,
        ]);

        // Ordered in Dec period, still Dipesan (excluded from Pengadaan Diterima, counted in total dipesan)
        Pengadaan::factory()->create([
            'tanggal_pesan' => '2026-12-03',
            'tanggal_terima' => null,
            'status_penerimaan' => StatusPenerimaan::Dipesan,
            'total_pengadaan' => 400000,
        ]);

        $response = $this->actingAs($superadmin)->get(route('laporan.index', [
            'dari' => '2026-12-01',
            'sampai' => '2026-12-10',
        ]));

        $response->assertOk();
        $response->assertSee('Gipsum Kritis Test');
        $response->assertSee('Rp 2.550.000');
        $response->assertSee('Piutang belum lunas: Rp 1.500.000');
        $response->assertSee('Rp 1.350.000');
        $response->assertSee('Total dipesan (semua): Rp 400.000');
        $response->assertSee('Rp 700.000');
        $response->assertSee('Belum dibayar: Rp 500.000');
        $response->assertSee('Rekap Pengadaan Bahan Diterima');
        $response->assertSee('Rekap Penggajian Tukang Dibayar');

        $pdfResponse = $this->actingAs($superadmin)->get(route('laporan.pdf', [
            'dari' => '2026-12-01',
            'sampai' => '2026-12-10',
        ]));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_duplicate_tukang_on_same_borongan_payroll_is_rejected(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $borongan = PesananBorongan::factory()->create(['status_proyek' => StatusProyek::Selesai]);
        $tukang = KaryawanTukang::factory()->create();

        // Duplicate tukang in same submission
        $this->actingAs($superadmin)->post(route('penggajian.store'), [
            'pesanan_borongan_id' => $borongan->id,
            'tanggal_diproses' => now()->toDateString(),
            'assignments' => [
                [
                    'karyawan_tukang_id' => $tukang->id,
                    'total_gaji' => 500000,
                    'status_bayar' => StatusBayarGaji::BelumDibayar->value,
                ],
                [
                    'karyawan_tukang_id' => $tukang->id,
                    'total_gaji' => 300000,
                    'status_bayar' => StatusBayarGaji::BelumDibayar->value,
                ],
            ],
        ])->assertSessionHasErrors('assignments.1.karyawan_tukang_id');

        // Re-assigning an already recorded tukang for the same borongan
        PenggajianTukang::factory()->for($borongan)->for($tukang)->create();

        $this->actingAs($superadmin)->post(route('penggajian.store'), [
            'pesanan_borongan_id' => $borongan->id,
            'tanggal_diproses' => now()->toDateString(),
            'assignments' => [
                [
                    'karyawan_tukang_id' => $tukang->id,
                    'total_gaji' => 500000,
                    'status_bayar' => StatusBayarGaji::BelumDibayar->value,
                ],
            ],
        ])->assertSessionHasErrors('assignments');
    }

    public function test_payroll_rejects_future_dates_non_selesai_borongan_inactive_tukang_and_early_payment_date(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $boronganBerjalan = PesananBorongan::factory()->create(['status_proyek' => StatusProyek::Berjalan]);
        $boronganSelesai = PesananBorongan::factory()->create(['status_proyek' => StatusProyek::Selesai]);
        $tukangAktif = KaryawanTukang::factory()->create(['status_karyawan' => StatusKaryawan::Aktif]);
        $tukangNonaktif = KaryawanTukang::factory()->create(['status_karyawan' => StatusKaryawan::Nonaktif]);

        // Future tanggal_diproses & tanggal_dibayar rejected
        $this->actingAs($superadmin)->post(route('penggajian.store'), [
            'pesanan_borongan_id' => $boronganSelesai->id,
            'tanggal_diproses' => now()->addDay()->toDateString(),
            'assignments' => [
                [
                    'karyawan_tukang_id' => $tukangAktif->id,
                    'total_gaji' => 500000,
                    'status_bayar' => StatusBayarGaji::Dibayar->value,
                    'tanggal_dibayar' => now()->addDays(2)->toDateString(),
                ],
            ],
        ])->assertSessionHasErrors(['tanggal_diproses', 'assignments.0.tanggal_dibayar']);

        // Non-Selesai borongan rejected
        $this->actingAs($superadmin)->post(route('penggajian.store'), [
            'pesanan_borongan_id' => $boronganBerjalan->id,
            'tanggal_diproses' => now()->toDateString(),
            'assignments' => [
                [
                    'karyawan_tukang_id' => $tukangAktif->id,
                    'total_gaji' => 500000,
                    'status_bayar' => StatusBayarGaji::BelumDibayar->value,
                ],
            ],
        ])->assertSessionHasErrors('pesanan_borongan_id');

        // Inactive tukang and tanggal_dibayar < tanggal_diproses rejected
        $this->actingAs($superadmin)->post(route('penggajian.store'), [
            'pesanan_borongan_id' => $boronganSelesai->id,
            'tanggal_diproses' => now()->toDateString(),
            'assignments' => [
                [
                    'karyawan_tukang_id' => $tukangNonaktif->id,
                    'total_gaji' => 500000,
                    'status_bayar' => StatusBayarGaji::Dibayar->value,
                    'tanggal_dibayar' => now()->subDay()->toDateString(),
                ],
            ],
        ])->assertSessionHasErrors(['assignments.0.karyawan_tukang_id', 'assignments.0.tanggal_dibayar']);
    }
}
