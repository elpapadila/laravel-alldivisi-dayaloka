<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan SPP - {{ $unit ?? 'Semua Unit' }}</title>
    <style>
        /* Mengatur font standar agar rapi di PDF */
        body { font-family: 'Helvetica', Arial, sans-serif; font-size: 11px; color: #333; line-height: 1.5; padding: 20px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }

        /* Header Laporan ala Kop Surat */
        .header { border-bottom: 2px solid #444; padding-bottom: 10px; margin-bottom: 25px; }
        .header h2 { margin: 0; font-size: 16px; color: #000; }
        .header p { margin: 5px 0 0; font-size: 11px; color: #555; letter-spacing: 1px; }

        /* Desain Tabel */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f8f9fa; padding: 10px 8px; border: 1px solid #dee2e6; font-size: 10px; text-transform: uppercase; color: #666; text-align: left; }
        td { padding: 8px; border: 1px solid #dee2e6; vertical-align: middle; }

        /* Judul Section */
        .section-title { font-size: 11px; font-weight: bold; color: #2c3e50; margin-bottom: 8px; display: block; border-left: 4px solid #1cc88a; padding-left: 10px; }
        .section-title.piutang { border-left-color: #36b9cc; }
        .section-title.tunggakan { border-left-color: #e74a3b; }

        /* Daftar Tunggakan (Dibuat Grid agar hemat kertas) */
        .tunggakan-list { margin: 0; padding: 10px; border: 1px solid #dee2e6; background: #fff8f7; }
        .tunggakan-item { display: inline-block; width: 31%; margin-bottom: 5px; color: #e74a3b; font-weight: bold; }

        /* Footer Total Pemasukan */
        .footer-total { margin-top: 15px; background-color: #2c3e50; color: #ffffff; padding: 15px; border-radius: 4px; }
        .total-text { font-size: 12px; }
        .total-amount { font-size: 16px; font-weight: bold; }

        /* Tanda Tangan */
        .signature-wrapper { margin-top: 40px; width: 100%; }
        .signature-box { float: right; width: 200px; text-align: center; }
    </style>
</head>
<body>
    <div class="header text-center">
        <h2>LAPORAN PEMBAYARAN SPP BIMBA</h2>
        <p class="text-uppercase">UNIT: {{ $unit ?? 'SEMUA UNIT' }} | PERIODE: {{ $bulanTeks }} {{ $tahun }}</p>
    </div>

    <span class="section-title">RINCIAN PEMASUKAN SPP (PERIODE {{ strtoupper($bulanTeks) }})</span>
    <table>
        <thead>
            <tr>
                <th width="40%">Kelompok Kelas</th>
                <th width="30%" class="text-right">Perhitungan</th>
                <th width="30%" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $totalBulanIni = 0; @endphp
            @forelse($bayarBulanIni->groupBy('siswa.kategori.nama_kelas') as $kelas => $items)
            @php $totalBulanIni += $items->sum('nominal_bayar'); @endphp
            <tr>
                <td>{{ count($items) }} Siswa Kelas {{ $kelas }}</td>
                <td class="text-right">{{ count($items) }} x Rp {{ number_format($items[0]->nominal_bayar, 0, ',', '.') }}</td>
                <td class="text-right font-bold">Rp {{ number_format($items->sum('nominal_bayar'), 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">Tidak ada data pemasukan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <span class="section-title piutang">RINCIAN PEMBAYARAN PIUTANG (BULAN SEBELUMNYA)</span>
    <table>
        <thead>
            <tr>
                <th width="40%">Nama Siswa (Kelas)</th>
                <th width="30%" class="text-center">Untuk Periode</th>
                <th width="30%" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @php $totalPiutang = 0; @endphp
            @forelse($bayarPiutang as $p)
            @php $totalPiutang += $p->nominal_bayar; @endphp
            <tr>
                <td>{{ $p->siswa->nama_anak }} ({{ $p->siswa->kategori->nama_kelas }})</td>
                <td class="text-center">{{ $p->bulan_bayar }} {{ $p->tahun_bayar }}</td>
                <td class="text-right font-bold">Rp {{ number_format($p->nominal_bayar, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center">Tidak ada data piutang.</td></tr>
            @endforelse
        </tbody>
    </table>

    <span class="section-title tunggakan">DAFTAR SISWA BELUM BAYAR (TAGIHAN {{ strtoupper($bulanTeks) }})</span>
    <div class="tunggakan-list">
        @forelse($belumBayar as $b)
            <span class="tunggakan-item">• {{ $b->nama_anak }}</span>
        @empty
            <div class="text-center" style="color: #1cc88a;">Semua siswa sudah lunas.</div>
        @endforelse
        <div style="clear: both;"></div>
    </div>

    <div class="footer-total">
        <table style="border: none; margin-bottom: 0; background: none;">
            <tr>
                <td style="border: none; padding: 0;" class="total-text text-uppercase font-bold">Total Keseluruhan Pemasukan:</td>
                <td style="border: none; padding: 0;" class="text-right total-amount">
                    Rp {{ number_format($totalBulanIni + $totalPiutang, 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="signature-wrapper">
        <div class="signature-box">
            <p>Bogor, {{ date('d F Y') }}</p>
            <p style="margin-bottom: 60px;">Petugas Administrasi,</p>
            <p class="font-bold">( ____________________ )</p>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>
