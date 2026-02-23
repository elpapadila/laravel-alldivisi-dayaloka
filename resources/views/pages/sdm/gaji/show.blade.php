<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $gaji->nama_karyawan }}</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 11px; margin: 0; padding: 0; }
        .container { width: 85%; margin: auto; padding: 10px 30px 30px 30px; }
        .header-table { width: 100%; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 20px; }
        .logo-img { width: 100%; height: auto; display: block; }
        .title { text-align: center; text-decoration: underline; font-weight: bold; margin-bottom: 25px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        .label { width: 25%; padding: 3px 0; }
        .separator { width: 2%; text-align: left; padding: 3px 0; }
        .value { width: 73%; padding: 3px 0; }
        .nominal-label { width: 50%; padding: 4px 0; }
        .nominal-sep { width: 5%; text-align: left; padding: 4px 0; }
        .nominal-value { width: 45%; text-align: right; padding: 4px 0; }
        .section-gap { margin-top: 20px; font-weight: bold; display: block; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .total-row { border-top: 1.5px solid #000; border-bottom: 1.5px solid #000; font-weight: bold; background-color: #f2f2f2; }
        .total-row td { padding: 10px 0; }
        .terbilang { font-style: italic; background: #efefef; padding: 10px; margin-top: 20px; border: 1px solid #ccc; }
        .footer-table { width: 100%; margin-top: 40px; text-align: center; }
        .sig-name { font-weight: bold; border-top: 1px solid #000; display: inline-block; padding-top: 5px; min-width: 150px; }
    </style>
</head>
<body>
    <div class="container">
        <table class="header-table">
            <tr><td width="100%" style="vertical-align: top; padding: 0;"><img src="{{ public_path('img/kop-surat.jpeg') }}" class="logo-img"></td></tr>
        </table>
        <div class="title">SLIP GAJI KARYAWAN</div>
        <table style="font-weight: bold;"> {{-- Langsung tebal satu tabel --}}
            <tr>
                <td class="label">NAMA</td>
                <td class="separator">:</td>
                <td class="value">{{ strtoupper($gaji->nama_karyawan) }}</td>
            </tr>
            <tr>
                <td class="label">JABATAN</td>
                <td class="separator">:</td>
                <td class="value">{{ $gaji->jabatan }}</td>
            </tr>
            <tr>
                <td class="label">PERIODE</td>
                <td class="separator">:</td>
                <td class="value">{{ \Carbon\Carbon::parse($gaji->periode)->translatedFormat('d F Y') }}</td>
            </tr>
        </table>

        <div class="section-gap">PENGHASILAN</div>
        <table>
            <tr><td class="nominal-label">GAJI POKOK</td><td class="nominal-sep">: Rp</td><td class="nominal-value">{{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</td></tr>
            <tr><td class="nominal-label">UANG MAKAN</td><td class="nominal-sep">: Rp</td><td class="nominal-value">{{ number_format($gaji->makan, 0, ',', '.') }}</td></tr>
            <tr><td class="nominal-label">TRANSPORT</td><td class="nominal-sep">: Rp</td><td class="nominal-value">{{ number_format($gaji->transport, 0, ',', '.') }}</td></tr>
            <tr><td class="nominal-label">TUNJANGAN JABATAN</td><td class="nominal-sep">: Rp</td><td class="nominal-value">{{ number_format($gaji->tunjangan_jabatan, 0, ',', '.') }}</td></tr>
            <tr><td class="nominal-label">MENGAJAR RTQ</td><td class="nominal-sep">: Rp</td><td class="nominal-value">{{ number_format($gaji->mengajar_rtq, 0, ',', '.') }}</td></tr>
            <tr><td class="nominal-label">BIMBEL</td><td class="nominal-sep">: Rp</td><td class="nominal-value">{{ number_format($gaji->kursus, 0, ',', '.') }}</td></tr>
            <tr><td class="nominal-label">PRIVATE</td><td class="nominal-sep">: Rp</td><td class="nominal-value">{{ number_format($gaji->private, 0, ',', '.') }}</td></tr>
            <tr><td class="nominal-label">KEAKTIFAN</td><td class="nominal-sep">: Rp</td><td class="nominal-value">{{ number_format($gaji->keaktifan, 0, ',', '.') }}</td></tr>
        </table>

        <div class="section-gap">POTONGAN</div>
        <table>
            {{-- Dana Pertanggungan dengan Bulan Dinamis --}}
            <tr>
                <td class="nominal-label">
                    DANA PERTANGGUNGAN ({{ strtoupper(\Carbon\Carbon::parse($gaji->periode)->translatedFormat('M')) }})
                </td>
                <td class="nominal-sep">: Rp</td>
                <td class="nominal-value">{{ number_format($gaji->pot_pertanggungan, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td class="nominal-label">ADMINISTRASI PAYROLL</td>
                <td class="nominal-sep">: Rp</td>
                <td class="nominal-value">{{ number_format($gaji->pot_payroll, 0, ',', '.') }}</td>
            </tr>

            {{-- Logika untuk Kehadiran: Muncul keterangan hari hanya jika > 0 --}}
            <tr>
                <td class="nominal-label">
                    KEHADIRAN @if($gaji->hari_tidak_hadir > 0) ({{ $gaji->hari_tidak_hadir }} HARI) @endif
                </td>
                <td class="nominal-sep">: Rp</td>
                <td class="nominal-value">{{ number_format($gaji->pot_kehadiran, 0, ',', '.') }}</td>
            </tr>

            {{-- Logika untuk Keterlambatan: Muncul keterangan menit hanya jika > 0 --}}
            <tr>
                <td class="nominal-label">
                    KETERLAMBATAN @if($gaji->menit_lambat > 0) ({{ $gaji->menit_lambat }} MENIT) @endif
                </td>
                <td class="nominal-sep">: Rp</td>
                <td class="nominal-value">{{ number_format($gaji->pot_keterlambatan, 0, ',', '.') }}</td>
            </tr>

            {{-- Potongan SP: Hanya muncul jika ada level SP --}}
            @if($gaji->sp_level > 0)
            <tr>
                <td class="nominal-label">SURAT PERINGATAN (SP {{ $gaji->sp_level }})</td>
                <td class="nominal-sep">: Rp</td>
                <td class="nominal-value">{{ number_format($gaji->pot_sp, 0, ',', '.') }}</td>
            </tr>
            @endif

            <tr>
                <td class="nominal-label">KASBON</td>
                <td class="nominal-sep">: Rp</td>
                <td class="nominal-value">{{ number_format($gaji->pot_kasbon, 0, ',', '.') }}</td>
            </tr>
        </table>

        <table style="margin-top: 25px;">
            <tr class="total-row">
                <td class="nominal-label" style="padding-left: 5px;">PENERIMAAN BERSIH</td>
                <td class="nominal-sep">: Rp.</td>
                <td class="nominal-value" style="padding-right: 5px;">{{ number_format($penerimaan_bersih, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="terbilang">Terbilang: <strong>{{ ucwords($terbilang) }}</strong></div>

        <table class="footer-table">
            <tr>
                <td width="50%">Penerima<br><br><br><br><br><span class="sig-name">{{ $gaji->nama_karyawan }}</span></td>
                <td width="50%">Mengetahui<br><br><br><br><br><span class="sig-name">FERAWATI S.I.KOM</span><br><small>Ketua Yayasan Tunas Dayaloka</small></td>
            </tr>
        </table>
    </div>
</body>
</html>
