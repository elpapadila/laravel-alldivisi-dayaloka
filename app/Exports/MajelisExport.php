<?php

namespace App\Exports;

use App\Models\Majelis;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MajelisExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $filters;
    private $totalDonasi = 0;
    private $totalGoals = 0;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Majelis::query()->with('user');

        if (!empty($this->filters['petugas_id'])) {
            $query->where('user_id', $this->filters['petugas_id']);
        }

        if (!empty($this->filters['start_date']) && !empty($this->filters['end_date'])) {
            $query->whereBetween('jadwal_sosialisasi', [
                $this->filters['start_date'] . ' 00:00:00',
                $this->filters['end_date'] . ' 23:59:59'
            ]);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'NAMA PETUGAS',
            'NAMA MAJELIS',
            'ALAMAT',
            'JADWAL TA\'LIM',
            'TANGGAL SOSIALISASI',
            'STATUS',
            'NOMINAL / JUMLAH'
        ];
    }

    public function map($majelis): array
    {
        // Hitung akumulasi untuk footer
        $this->totalDonasi += $majelis->jumlah_donasi;
        $this->totalGoals += $majelis->jumlah_goals;

        return [
            $majelis->user->name ?? '-',
            $majelis->nama_majelis,
            $majelis->alamat,
            $majelis->jadwal_talim,
            date('d/m/Y', strtotime($majelis->jadwal_sosialisasi)),
            $majelis->status,
            $majelis->status == 'Donasi'
                ? 'Rp ' . number_format($majelis->jumlah_donasi, 0, ',', '.')
                : $majelis->jumlah_goals . ' Goals'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Tambahkan baris total secara manual di akhir baris
        $lastRow = $sheet->getHighestRow() + 1;

        $sheet->setCellValue('F' . $lastRow, 'TOTAL DONASI:');
        $sheet->setCellValue('G' . $lastRow, 'Rp ' . number_format($this->totalDonasi, 0, ',', '.'));

        $sheet->setCellValue('F' . ($lastRow + 1), 'TOTAL GOALS:');
        $sheet->setCellValue('G' . ($lastRow + 1), $this->totalGoals . ' Goals');

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4E73DF']
                ],
            ],
            $lastRow => ['font' => ['bold' => true]],
            ($lastRow + 1) => ['font' => ['bold' => true]],
        ];
    }
}
