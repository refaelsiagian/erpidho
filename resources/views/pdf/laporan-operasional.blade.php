@extends('pdf.layout', ['title' => 'Laporan Operasional'])

@section('content')
    <div class="doc-title">Laporan Operasional Usaha Ridho Gipsum</div>
    <p><strong>Periode:</strong> {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</p>

    <table class="items" style="margin-bottom: 16px;">
        <thead>
            <tr>
                <th>Ringkasan Operasional</th>
                <th class="right">Nilai</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Penjualan Langsung Lunas ({{ $penjualans->count() }} transaksi)</td>
                <td class="right">{{ \App\Support\Rupiah::format($totalPenjualanLangsung) }}</td>
            </tr>
            <tr>
                <td>Pesanan Borongan Lunas ({{ $borongans->count() }} proyek)</td>
                <td class="right">{{ \App\Support\Rupiah::format($totalBorongan) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total Pemasukan Lunas Periode</td>
                <td class="right">{{ \App\Support\Rupiah::format($totalOmzet) }}</td>
            </tr>
            <tr>
                <td>Piutang Pelanggan Belum Lunas (Saat Ini)</td>
                <td class="right">{{ \App\Support\Rupiah::format($totalPiutangBelumLunas) }}</td>
            </tr>
            <tr>
                <td>Pengeluaran Pengadaan Bahan (Diterima)</td>
                <td class="right">{{ \App\Support\Rupiah::format($totalPengadaan) }}</td>
            </tr>
            <tr>
                <td>Pengeluaran Gaji Tukang Dibayar ({{ $penggajians->count() }} slip)</td>
                <td class="right">{{ \App\Support\Rupiah::format($totalGajiTukang) }}</td>
            </tr>
            <tr>
                <td>Kewajiban Gaji Belum Dibayar (Saat Ini)</td>
                <td class="right">{{ \App\Support\Rupiah::format($totalGajiBelumDibayar) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="doc-title" style="font-size: 12px;">Rekap Pengadaan Bahan Diterima</div>
    <table class="items" style="margin-bottom: 16px;">
        <thead>
            <tr>
                <th>Kode PGD</th>
                <th>Supplier</th>
                <th class="center">Tanggal Terima</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengadaans as $pgd)
                <tr>
                    <td>{{ $pgd->kode_pengadaan }}</td>
                    <td>{{ $pgd->supplier->nama_supplier }}</td>
                    <td class="center">{{ $pgd->tanggal_terima?->format('d/m/Y') }}</td>
                    <td class="right">{{ \App\Support\Rupiah::format($pgd->total_pengadaan) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Tidak ada pengadaan diterima pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="doc-title" style="font-size: 12px;">Rekap Penggajian Tukang Dibayar</div>
    <table class="items" style="margin-bottom: 16px;">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tukang</th>
                <th>Proyek</th>
                <th class="center">Tanggal Dibayar</th>
                <th class="right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penggajians as $gaji)
                <tr>
                    <td>{{ $gaji->kode_gaji }}</td>
                    <td>{{ $gaji->karyawanTukang->nama_tukang }}</td>
                    <td>{{ $gaji->pesananBorongan->kode_borongan }}</td>
                    <td class="center">{{ $gaji->tanggal_dibayar?->format('d/m/Y') }}</td>
                    <td class="right">{{ \App\Support\Rupiah::format($gaji->total_gaji) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="center">Tidak ada gaji dibayar pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="doc-title" style="font-size: 12px;">Laporan Sisa Stok Material</div>
    <table class="items">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Material</th>
                <th class="center">Stok Sisa</th>
                <th class="center">Min</th>
                <th class="center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materials as $m)
                <tr>
                    <td>{{ $m->kode_barang }}</td>
                    <td>{{ $m->nama_barang }}</td>
                    <td class="center">{{ $m->stok_sisa }} {{ $m->satuan->value }}</td>
                    <td class="center">{{ $m->batas_minimum }}</td>
                    <td class="center">{{ $m->isStokKritis() ? 'Kritis' : 'Aman' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

